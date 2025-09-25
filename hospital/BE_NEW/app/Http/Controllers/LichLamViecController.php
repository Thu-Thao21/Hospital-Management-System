<?php

namespace App\Http\Controllers;

use App\Models\BacSi;
use App\Models\LichLamViec;
use App\Models\ChiTietDatLich;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LichLamViecController extends Controller
{
    public function getNgayLamViecBacSi(Request $request)
    {
        $idBacSi = $request->id_bac_si;
        if (empty($idBacSi)) {
            return response()->json([
                'status' => false,
                'message' => 'Thiếu thông tin bác sĩ'
            ]);
        }

        if (!BacSi::where('id', $idBacSi)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Bác sĩ không tồn tại'
            ]);
        }

        $today = now()->toDateString();
        $data = LichLamViec::where('id_bac_si', $idBacSi)
            ->whereDate('ngay_lam_viec', '>=', $today)
            ->orderBy('ngay_lam_viec')
            ->orderBy('thoi_gian_bat_dau')
            ->select('ngay_lam_viec', 'thoi_gian_bat_dau', 'thoi_gian_ket_thuc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $data,
        ]);
    }

    public function getDataLichLamViec(Request $request)
    {
        $data = LichLamViec::join('bac_sis', 'lich_lam_viecs.id_bac_si', '=', 'bac_sis.id')
            ->leftJoin('chi_tiet_dat_lichs', function ($join) {
                $join->on('chi_tiet_dat_lichs.id_bac_si', '=', 'bac_sis.id')
                    ->on(DB::raw('DATE(chi_tiet_dat_lichs.thoi_gian_bat_dau)'), '=', 'lich_lam_viecs.ngay_lam_viec')
                    ->on('chi_tiet_dat_lichs.thoi_gian_bat_dau', '<', 'lich_lam_viecs.thoi_gian_ket_thuc')
                    ->on('chi_tiet_dat_lichs.thoi_gian_ket_thuc', '>', 'lich_lam_viecs.thoi_gian_bat_dau');
            })
            ->leftJoin('phieu_dat_lichs', 'chi_tiet_dat_lichs.id_phieu_dat_lich', '=', 'phieu_dat_lichs.id')
            ->leftJoin('benh_nhans', 'phieu_dat_lichs.id_benh_nhan', '=', 'benh_nhans.id')
            ->select(
                'lich_lam_viecs.ngay_lam_viec',
                'lich_lam_viecs.thoi_gian_bat_dau',
                'lich_lam_viecs.thoi_gian_ket_thuc',
                'bac_sis.ho_ten as ten_bac_si',
                'bac_sis.chuc_danh',
                'bac_sis.so_dien_thoai as so_dien_thoai_bac_si',
                DB::raw('SUM(CASE WHEN phieu_dat_lichs.tinh_trang = 1 THEN 1 ELSE 0 END) as so_lich_xac_nhan'),
                DB::raw('GROUP_CONCAT(DISTINCT benh_nhans.ho_ten SEPARATOR ", ") as ten_benh_nhan'),
                DB::raw('GROUP_CONCAT(DISTINCT benh_nhans.so_dien_thoai SEPARATOR ", ") as so_dien_thoai_benh_nhan'),
                DB::raw('CASE WHEN SUM(CASE WHEN phieu_dat_lichs.tinh_trang = 1 THEN 1 ELSE 0 END) > 0 THEN "Đã đặt Lịch" ELSE "Chưa đặt Lịch" END as tinh_trang')
            )
            ->groupBy(
                'lich_lam_viecs.ngay_lam_viec',
                'lich_lam_viecs.thoi_gian_bat_dau',
                'lich_lam_viecs.thoi_gian_ket_thuc',
                'bac_sis.ho_ten',
                'bac_sis.chuc_danh',
                'bac_sis.so_dien_thoai'
            )
            ->orderBy('lich_lam_viecs.ngay_lam_viec', 'desc')
            ->orderBy('lich_lam_viecs.thoi_gian_bat_dau')
            ->get();
        return response()->json([
            'status' => true,
            'message' => 'Lấy dữ liệu lịch làm việc của tất cả bác sĩ thành công',
            'data' => $data,
        ]);
    }

    public function timKiemLichLamViec(Request $request)
    {
        $noi_dung = $request->noi_dung;
        $tu_ngay = $request->tu_ngay;
        $den_ngay = $request->den_ngay;

        $query = LichLamViec::join('bac_sis', 'lich_lam_viecs.id_bac_si', '=', 'bac_sis.id')
            ->select(
                'lich_lam_viecs.*',
                'bac_sis.ho_ten',
                'bac_sis.chuc_danh'
            );
        if ($tu_ngay) {
            $query->whereDate('lich_lam_viecs.ngay_lam_viec', '>=', $tu_ngay);
        }

        if ($den_ngay) {
            $query->whereDate('lich_lam_viecs.ngay_lam_viec', '<=', $den_ngay);
        }

        if ($noi_dung) {
            $query->where('bac_sis.ho_ten', 'like', '%' . $noi_dung . '%');
        }

        $data = $query->orderBy('lich_lam_viecs.ngay_lam_viec', 'desc')
            ->orderBy('lich_lam_viecs.thoi_gian_bat_dau')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Tìm kiếm lịch làm việc thành công',
            'data' => $data,
        ]);
    }
    public function createLichLamViec(Request $request)
    {
        if (
            empty($request->id_bac_si) || empty($request->ngay_lam_viec) ||
            empty($request->thoi_gian_bat_dau) || empty($request->thoi_gian_ket_thuc)
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Thiếu thông tin bắt buộc'
            ]);
        }

        // Kiểm tra bác sĩ tồn tại
        if (!BacSi::where('id', $request->id_bac_si)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Bác sĩ không tồn tại'
            ]);
        }

        $ngayLamViec = $request->ngay_lam_viec;
        $thoiGianBatDau = $request->thoi_gian_bat_dau;
        $thoiGianKetThuc = $request->thoi_gian_ket_thuc;
        $tuDongChiaCa = $request->tu_dong_chia_ca ?? false;
        $thoiGianMoiCa = $request->thoi_gian_moi_ca ?? 30; // phút

        // Kiểm tra ngày không được trong quá khứ
        if (Carbon::parse($ngayLamViec)->isPast()) {
            return response()->json([
                'status' => false,
                'message' => 'Không thể tạo lịch làm việc trong quá khứ'
            ]);
        }

        // Kiểm tra thời gian hợp lệ
        if (Carbon::parse($thoiGianBatDau)->gte(Carbon::parse($thoiGianKetThuc))) {
            return response()->json([
                'status' => false,
                'message' => 'Thời gian bắt đầu phải nhỏ hơn thời gian kết thúc'
            ]);
        }

        try {
            DB::beginTransaction();

            if ($tuDongChiaCa) {
                // Tự động chia ca theo thời gian chỉ định
                $batDau = Carbon::parse($thoiGianBatDau);
                $ketThuc = Carbon::parse($thoiGianKetThuc);

                while ($batDau->lt($ketThuc)) {
                    $caKetThuc = $batDau->copy()->addMinutes($thoiGianMoiCa);

                    if ($caKetThuc->gt($ketThuc)) {
                        $caKetThuc = $ketThuc;
                    }

                    // Kiểm tra trùng lịch
                    $trungLich = $this->kiemTraTrungLich(
                        $request->id_bac_si,
                        $ngayLamViec,
                        $batDau->format('H:i:s'),
                        $caKetThuc->format('H:i:s')
                    );

                    if (!$trungLich) {
                        LichLamViec::create([
                            'id_bac_si' => $request->id_bac_si,
                            'ngay_lam_viec' => $ngayLamViec,
                            'thoi_gian_bat_dau' => $batDau->format('H:i:s'),
                            'thoi_gian_ket_thuc' => $caKetThuc->format('H:i:s')
                        ]);
                    }

                    $batDau = $caKetThuc;
                }
            } else {
                // Tạo một ca làm việc duy nhất
                $trungLich = $this->kiemTraTrungLich(
                    $request->id_bac_si,
                    $ngayLamViec,
                    $thoiGianBatDau,
                    $thoiGianKetThuc
                );

                if ($trungLich) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Thời gian này đã có lịch làm việc hoặc lịch hẹn'
                    ]);
                }

                LichLamViec::create([
                    'id_bac_si' => $request->id_bac_si,
                    'ngay_lam_viec' => $ngayLamViec,
                    'thoi_gian_bat_dau' => $thoiGianBatDau,
                    'thoi_gian_ket_thuc' => $thoiGianKetThuc
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Tạo lịch làm việc thành công'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }
    public function updateLichLamViec(Request $request)
    {
        if (empty($request->id) || empty($request->thoi_gian_bat_dau) || empty($request->thoi_gian_ket_thuc)) {
            return response()->json([
                'status' => false,
                'message' => 'Thiếu thông tin bắt buộc'
            ]);
        }

        $lichLamViec = LichLamViec::find($request->id);
        if (!$lichLamViec) {
            return response()->json([
                'status' => false,
                'message' => 'Lịch làm việc không tồn tại'
            ]);
        }

        // Kiểm tra trùng lịch (loại trừ chính nó)
        $trungLich = $this->kiemTraTrungLich(
            $lichLamViec->id_bac_si,
            $lichLamViec->ngay_lam_viec,
            $request->thoi_gian_bat_dau,
            $request->thoi_gian_ket_thuc,
            $request->id
        );

        if ($trungLich) {
            return response()->json([
                'status' => false,
                'message' => 'Thời gian này đã có lịch làm việc hoặc lịch hẹn'
            ]);
        }

        try {
            $lichLamViec->update([
                'thoi_gian_bat_dau' => $request->thoi_gian_bat_dau,
                'thoi_gian_ket_thuc' => $request->thoi_gian_ket_thuc
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Cập nhật lịch làm việc thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }
    public function deleteLichLamViec(Request $request)
    {
        if (empty($request->id)) {
            return response()->json([
                'status' => false,
                'message' => 'Thiếu ID lịch làm việc'
            ]);
        }

        $lichLamViec = LichLamViec::find($request->id);
        if (!$lichLamViec) {
            return response()->json([
                'status' => false,
                'message' => 'Lịch làm việc không tồn tại'
            ]);
        }

        // Kiểm tra xem có lịch hẹn nào đã đặt vào thời gian này không
        $coLichHen = ChiTietDatLich::where('id_bac_si', $lichLamViec->id_bac_si)
            ->whereDate('thoi_gian_bat_dau', $lichLamViec->ngay_lam_viec)
            ->whereTime('thoi_gian_bat_dau', '>=', $lichLamViec->thoi_gian_bat_dau)
            ->whereTime('thoi_gian_bat_dau', '<', $lichLamViec->thoi_gian_ket_thuc)
            ->exists();

        if ($coLichHen) {
            return response()->json([
                'status' => false,
                'message' => 'Không thể xóa lịch làm việc đã có bệnh nhân đặt hẹn'
            ]);
        }

        try {
            $lichLamViec->delete();

            return response()->json([
                'status' => true,
                'message' => 'Xóa lịch làm việc thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }
    public function kiemTraTrungLich($idBacSi, $ngayLamViec, $thoiGianBatDau, $thoiGianKetThuc, $excludeId = null)
    {
        $query = LichLamViec::where('id_bac_si', $idBacSi)
            ->where('ngay_lam_viec', $ngayLamViec)
            ->where(function ($q) use ($thoiGianBatDau, $thoiGianKetThuc) {
                $q->where(function ($subQ) use ($thoiGianBatDau, $thoiGianKetThuc) {
                    $subQ->where('thoi_gian_bat_dau', '<', $thoiGianKetThuc)
                        ->where('thoi_gian_ket_thuc', '>', $thoiGianBatDau);
                });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $trungLichHen = ChiTietDatLich::where('id_bac_si', $idBacSi)
            ->whereDate('thoi_gian_bat_dau', $ngayLamViec)
            ->where(function ($q) use ($thoiGianBatDau, $thoiGianKetThuc) {
                $q->where(function ($subQ) use ($thoiGianBatDau, $thoiGianKetThuc) {
                    $subQ->where('thoi_gian_bat_dau', '<', $thoiGianKetThuc)
                        ->where('thoi_gian_ket_thuc', '>', $thoiGianBatDau);
                });
            })
            ->exists();

        return $query->exists() || $trungLichHen;
    }

    /**
     * Tạo lịch làm việc hàng loạt theo tuần
     */
    public function createLichLamViecHangLoat(Request $request)
    {
        $request->validate([
            'id_bac_si' => 'required|exists:bac_sis,id',
            'ngay_bat_dau' => 'required|date',
            'ngay_ket_thuc' => 'required|date|after:ngay_bat_dau',
            'thu_trong_tuan' => 'required|array|min:1', // [1,2,3,4,5,6,7] - 1=Thứ 2, 7=Chủ nhật
            'thoi_gian_bat_dau' => 'required|date_format:H:i',
            'thoi_gian_ket_thuc' => 'required|date_format:H:i|after:thoi_gian_bat_dau',
        ]);

        $idBacSi = $request->id_bac_si;
        $ngayBatDau = Carbon::parse($request->ngay_bat_dau);
        $ngayKetThuc = Carbon::parse($request->ngay_ket_thuc);
        $thoiGianBatDau = $request->thoi_gian_bat_dau;
        $thoiGianKetThuc = $request->thoi_gian_ket_thuc;
        $thuTrongTuan = $request->thu_trong_tuan;

        $lichDaTao = 0;
        $lichTrung = 0;
        $errors = [];

        // Lặp từ ngày bắt đầu đến ngày kết thúc
        $currentDate = $ngayBatDau->copy();

        while ($currentDate->lte($ngayKetThuc)) {
            // Kiểm tra xem ngày này có trong thứ được chọn không
            $thuTrongTuanHienTai = $currentDate->dayOfWeek;
            // Carbon: 1=Thứ 2, 7=Chủ nhật
            if (in_array($thuTrongTuanHienTai, $thuTrongTuan)) {

                // Kiểm tra xem bác sĩ đã có lịch làm việc trong ngày này chưa
                $lichTrungLap = LichLamViec::where('id_bac_si', $idBacSi)
                    ->where('ngay_lam_viec', $currentDate->format('Y-m-d'))
                    ->where(function ($query) use ($thoiGianBatDau, $thoiGianKetThuc) {
                        $query->where(function ($q) use ($thoiGianBatDau, $thoiGianKetThuc) {
                            // Kiểm tra xem thời gian có bị chồng lấp không
                            $q->where('thoi_gian_bat_dau', '<', $thoiGianKetThuc)
                                ->where('thoi_gian_ket_thuc', '>', $thoiGianBatDau);
                        });
                    })
                    ->exists();

                if (!$lichTrungLap) {
                    // Tạo lịch làm việc mới
                    LichLamViec::create([
                        'id_bac_si' => $idBacSi,
                        'ngay_lam_viec' => $currentDate->format('Y-m-d'),
                        'thoi_gian_bat_dau' => $thoiGianBatDau,
                        'thoi_gian_ket_thuc' => $thoiGianKetThuc,
                    ]);
                    $lichDaTao++;
                } else {
                    $lichTrung++;
                    $errors[] = "Ngày {$currentDate->format('d/m/Y')} đã có lịch làm việc";
                }
            }

            $currentDate->addDay();
        }

        $bacSi = BacSi::find($idBacSi);

        return response()->json([
            'status' => true,
            'message' => "Tạo lịch làm việc thành công cho bác sĩ {$bacSi->ho_ten}",
            'data' => [
                'lich_da_tao' => $lichDaTao,
                'lich_trung_lap' => $lichTrung,
                'errors' => $errors,
                'ngay_bat_dau' => $ngayBatDau->format('d/m/Y'),
                'ngay_ket_thuc' => $ngayKetThuc->format('d/m/Y'),
                'thoi_gian' => "{$thoiGianBatDau} - {$thoiGianKetThuc}"
            ]
        ]);
    }

    /**
     * Lấy lịch làm việc với trạng thái (có lịch hẹn hay chưa)
     */
    public function getLichLamViecWithTrangThai(Request $request)
    {
        $request->validate([
            'id_bac_si' => 'required|exists:bac_sis,id',
            'tu_ngay' => 'required|date',
            'den_ngay' => 'required|date|after:tu_ngay',
        ]);

        $idBacSi = $request->id_bac_si;
        $tuNgay = $request->tu_ngay;
        $denNgay = $request->den_ngay;

        $data = LichLamViec::select([
            'lich_lam_viecs.id',
            'lich_lam_viecs.ngay_lam_viec',
            'lich_lam_viecs.thoi_gian_bat_dau',
            'lich_lam_viecs.thoi_gian_ket_thuc',
            'bac_sis.ho_ten as ten_bac_si',
            DB::raw('COUNT(chi_tiet_dat_lichs.id) as so_lich_hen'),
            DB::raw('CASE
                    WHEN COUNT(chi_tiet_dat_lichs.id) = 0 THEN "AVAILABLE"
                    WHEN COUNT(chi_tiet_dat_lichs.id) > 0 THEN "BUSY"
                    ELSE "AVAILABLE"
                END as trang_thai')
        ])
            ->join('bac_sis', 'lich_lam_viecs.id_bac_si', '=', 'bac_sis.id')
            ->leftJoin('chi_tiet_dat_lichs', function ($join) {
                $join->on('chi_tiet_dat_lichs.id_bac_si', '=', 'lich_lam_viecs.id_bac_si')
                    ->on(DB::raw('DATE(chi_tiet_dat_lichs.thoi_gian_bat_dau)'), '=', 'lich_lam_viecs.ngay_lam_viec')
                    ->on(DB::raw('chi_tiet_dat_lichs.thoi_gian_bat_dau'), '>=', 'lich_lam_viecs.thoi_gian_bat_dau')
                    ->on(DB::raw('chi_tiet_dat_lichs.thoi_gian_bat_dau'), '<', 'lich_lam_viecs.thoi_gian_ket_thuc')
                    ->where('chi_tiet_dat_lichs.thoi_gian_bat_dau', '>=', now()); // Chỉ lấy lịch hẹn trong tương lai
            })
            ->where('lich_lam_viecs.id_bac_si', $idBacSi)
            ->whereBetween('lich_lam_viecs.ngay_lam_viec', [$tuNgay, $denNgay])
            ->groupBy('lich_lam_viecs.id', 'lich_lam_viecs.ngay_lam_viec', 'lich_lam_viecs.thoi_gian_bat_dau', 'lich_lam_viecs.thoi_gian_ket_thuc', 'bac_sis.ho_ten')
            ->orderBy('lich_lam_viecs.ngay_lam_viec')
            ->orderBy('lich_lam_viecs.thoi_gian_bat_dau')
            ->get();

        // Thêm thông tin chi tiết về lịch hẹn
        foreach ($data as $lich) {
            if ($lich->so_lich_hen > 0) {
                $lich->chi_tiet_lich_hen = ChiTietDatLich::select([
                    'chi_tiet_dat_lichs.id',
                    'chi_tiet_dat_lichs.thoi_gian_bat_dau',
                    'chi_tiet_dat_lichs.thoi_gian_ket_thuc',
                    'benh_nhans.ho_ten as ten_benh_nhan',
                    'phieu_dat_lichs.ly_do_kham',
                    'phieu_dat_lichs.tinh_trang'
                ])
                    ->join('phieu_dat_lichs', 'chi_tiet_dat_lichs.id_phieu_dat_lich', '=', 'phieu_dat_lichs.id')
                    ->join('benh_nhans', 'phieu_dat_lichs.id_benh_nhan', '=', 'benh_nhans.id')
                    ->where('chi_tiet_dat_lichs.id_bac_si', $idBacSi)
                    ->whereDate('chi_tiet_dat_lichs.thoi_gian_bat_dau', $lich->ngay_lam_viec)
                    ->where('chi_tiet_dat_lichs.thoi_gian_bat_dau', '>=', $lich->thoi_gian_bat_dau)
                    ->where('chi_tiet_dat_lichs.thoi_gian_bat_dau', '<', $lich->thoi_gian_ket_thuc)
                    ->get();
            } else {
                $lich->chi_tiet_lich_hen = collect([]);
            }
        }

        return response()->json([
            'status' => true,
            'data' => $data,
            'summary' => [
                'tong_ca_lam_viec' => $data->count(),
                'ca_trong' => $data->where('trang_thai', 'AVAILABLE')->count(),
                'ca_ban' => $data->where('trang_thai', 'BUSY')->count(),
            ]
        ]);
    }
}

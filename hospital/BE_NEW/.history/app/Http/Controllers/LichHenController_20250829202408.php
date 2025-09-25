<?php

namespace App\Http\Controllers;

use App\Models\BacSi;
use App\Models\BenhNhan;
use App\Models\ChiTietDatLich;
use App\Models\LichLamViec;
use App\Models\PhieuDatLich;
use Illuminate\Http\Request;
use App\Http\Requests\LichHen\CreateLichHenRequest;
use App\Http\Requests\LichHen\XacNhanLichHenRequest;
use App\Http\Requests\LichHen\HoanThanhLichHenRequest;
use App\Http\Requests\LichHen\HuyLichHenRequest;
use App\Http\Requests\LichHen\TimKiemLichHenRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class LichHenController extends Controller
{
    public function getLichHenData(Request $request)
    {
        $data = BenhNhan::join('phieu_dat_lichs', 'benh_nhans.id', '=', 'phieu_dat_lichs.id_benh_nhan')
            ->join('chi_tiet_dat_lichs', 'phieu_dat_lichs.id', '=', 'chi_tiet_dat_lichs.id_phieu_dat_lich')
            ->join('bac_sis', 'chi_tiet_dat_lichs.id_bac_si', '=', 'bac_sis.id')
            ->select('benh_nhans.id', 'benh_nhans.ho_ten as ht_benhNhan', 'phieu_dat_lichs.ngay_dat_hen', 'phieu_dat_lichs.ly_do_kham', 'bac_sis.ho_ten as ht_bs', 'phieu_dat_lichs.tinh_trang', 'chi_tiet_dat_lichs.thoi_gian_bat_dau', 'chi_tiet_dat_lichs.thoi_gian_ket_thuc')
            ->get();
        return response()->json([
            'status'  => true,
            'message' => 'Đã lấy dữ liệu thành công',
            'data'    => $data
        ]);
    }
    public function timKiemLichHen(Request $request) {}
    public function createLichHen(CreateLichHenRequest $request)
    {
        try {
            $data = DB::transaction(function () use ($request) {
                // Dùng findOrFail để tìm theo ID, nếu không thấy sẽ tự động báo lỗi 404
                // Điều này an toàn hơn là tìm theo tên
                $benhnhan = BenhNhan::findOrFail($request->id_benh_nhan);
                $bacsi = BacSi::findOrFail($request->id_bac_si);

                // Tạo phiếu đặt lịch
                $phieuDatLich = PhieuDatLich::create([
                    'id_benh_nhan'  => $benhnhan->id,
                    'ngay_dat_hen'  => $request->ngay_dat_hen,
                    'ly_do_kham'    => $request->ly_do_kham,
                ]);

                // Tạo chi tiết đặt lịch, gắn với phiếu vừa tạo
                $chiTietDatLich = ChiTietDatLich::create([
                    'id_phieu_dat_lich' => $phieuDatLich->id,
                    'id_bac_si'         => $bacsi->id,
                    'thoi_gian_bat_dau' => $request->thoi_gian_bat_dau,
                    'thoi_gian_ket_thuc' => $request->thoi_gian_ket_thuc,
                ]);

                // Trả về dữ liệu đã tạo để sử dụng bên ngoài transaction
                return ['phieu' => $phieuDatLich, 'chi_tiet' => $chiTietDatLich];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Đã đặt lịch hẹn thành công!',
                'data'    => $data,
            ], 201); // Sử dụng HTTP status code 201 cho việc tạo mới thành công

        } catch (ModelNotFoundException $e) {
            // Bắt lỗi nếu không tìm thấy bệnh nhân hoặc bác sĩ
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy thông tin bệnh nhân hoặc bác sĩ.',
            ], 404); // Lỗi 404 Not Found

        } catch (\Exception $e) {
            // Bắt các lỗi chung khác
            // Log::error($e); // Nên log lỗi lại để debug
            return response()->json([
                'status'  => false,
                'message' => 'Đã có lỗi xảy ra, vui lòng thử lại.',
            ], 500); // Lỗi 500 Internal Server Error
        }
    }
    public function xacNhanLichHen(XacNhanLichHenRequest $request) {}
    public function hoanThanhLichHen(HoanThanhLichHenRequest $request) {}
    public function huyLichHen(HuyLichHenRequest $request) {}
    public function changeStatusLichHen(Request $request) {}
}

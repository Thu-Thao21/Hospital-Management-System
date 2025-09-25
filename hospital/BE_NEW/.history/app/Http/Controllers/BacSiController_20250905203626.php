<?php

namespace App\Http\Controllers;

use App\Http\Requests\BacSi\CapNhatLichCaNhanRequest;
use App\Http\Requests\BacSi\CapNhatLichLamViecRequest;
use App\Http\Requests\BacSi\CapNhatThongTinCaNhanRequest;
use App\Http\Requests\BacSi\DangKyRequest;
use App\Http\Requests\BacSi\ThemLichLamViecRequest;
use App\Http\Requests\BacSi\ThemMoiLichCaNhanRequest;
use App\Http\Requests\BacSi\XoaLichLamViecRequest;
use App\Http\Requests\BacSi\UpdateProfileRequest;
use App\Http\Requests\BacSi\ChangePasswordRequest;
use App\Http\Requests\ChangeStatusBacSiRequest;
use App\Http\Requests\CreateBacSiRequest;
use App\Http\Requests\DeleteBacSiRequest;
use App\Http\Requests\UpdateBacSiRequest;
use App\Models\BacSi;
use App\Models\BacSiChuyenNganh;
use App\Models\ChucVu;
use App\Models\LichLamViec;
use App\Models\ChiTietDatLich;
use App\Models\BenhNhan;
use App\Models\ChuyenKhoa;
use App\Models\PhongKham;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class BacSiController extends Controller
{

    // Quản lý bác sĩ
    public function getDataBacSi()
    {
        $data = BacSi::join('phong_khams', 'bac_sis.id_phong_kham', '=', 'phong_khams.id')
            ->join('bac_si_chuyen_nganhs', 'bac_sis.id', '=', 'bac_si_chuyen_nganhs.id_bac_si')
            ->join('chuyen_khoas', 'bac_si_chuyen_nganhs.id_chuyen_khoa', '=', 'chuyen_khoas.id')
            ->select(
                'bac_sis.id',
                'bac_sis.ho_ten',
                'bac_sis.email',
                'bac_sis.so_dien_thoai',
                'bac_sis.ngay_sinh',
                'bac_sis.gioi_tinh',
                'bac_sis.chuc_danh',
                'bac_sis.so_nam_kinh_nghiem',
                'bac_sis.mo_ta',
                'bac_sis.kinh_nghiem_lam_viec',
                'bac_sis.qua_trinh_dao_tao',
                'bac_sis.chung_chi',
                'bac_sis.thanh_tuu',
                'bac_sis.thanh_vien_to_chuc',
                'bac_sis.tinh_trang',
                'bac_sis.hinh_anh',
                'bac_sis.id_phong_kham',
                'phong_khams.ten_phong_kham',
                DB::raw("GROUP_CONCAT(chuyen_khoas.ten_chuyen_khoa SEPARATOR ', ') as list_chuyen_khoa")
            )
            ->orderBy('bac_sis.id', 'desc')
            ->groupBy(
                'bac_sis.id',
                'bac_sis.ho_ten',
                'bac_sis.email',
                'bac_sis.so_dien_thoai',
                'bac_sis.ngay_sinh',
                'bac_sis.gioi_tinh',
                'bac_sis.chuc_danh',
                'bac_sis.so_nam_kinh_nghiem',
                'bac_sis.mo_ta',
                'bac_sis.kinh_nghiem_lam_viec',
                'bac_sis.qua_trinh_dao_tao',
                'bac_sis.chung_chi',
                'bac_sis.thanh_tuu',
                'bac_sis.thanh_vien_to_chuc',
                'bac_sis.tinh_trang',
                'bac_sis.hinh_anh',
                'bac_sis.id_phong_kham',
                'phong_khams.ten_phong_kham'
            )
            ->get();
        return response()->json([
            'status' => true,
            'message' => 'Lấy dữ liệu bác sĩ thành công',
            'data' => $data,
        ]);
    }
    public function storeBacSi(CreateBacSiRequest $request)
    {
        $bs = BacSi::create([
            'ho_ten'            => $request->ho_ten,
            'email'             => $request->email,
            'password'          => bcrypt('123456'),
            'so_dien_thoai'     => $request->so_dien_thoai,
            'ngay_sinh'         => $request->ngay_sinh,
            'gioi_tinh'         => $request->gioi_tinh,
            'id_phong_kham'     => $request->id_phong_kham,
            'chuc_danh'         => $request->chuc_danh,
            'so_nam_kinh_nghiem'   => $request->so_nam_kinh_nghiem,
            'mo_ta'             => $request->mo_ta,
            'kinh_nghiem_lam_viec' => $request->kinh_nghiem_lam_viec,
            'qua_trinh_dao_tao' => $request->qua_trinh_dao_tao,
            'chung_chi'         => $request->chung_chi,
            'thanh_tuu'         => $request->thanh_tuu,
            'thanh_vien_to_chuc' => $request->thanh_vien_to_chuc,
            'tinh_trang'        => $request->tinh_trang,
            'hinh_anh'          => $request->hinh_anh,
        ]);
        if (!empty($request->chuyen_khoa)) {
            $items = [];
            foreach ((array) $request->chuyen_khoa as $ck) {
                if ($ck !== null && $ck !== '') {
                    $items[] = [
                        'id_bac_si' => $bs->id,
                        'id_chuyen_khoa' => (int) $ck,
                    ];
                }
            }
            if (!empty($items)) {
                BacSiChuyenNganh::insert($items);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Thêm mới bác sĩ ' . $request->ho_ten . ' thành công',
            'data' => $bs,
        ]);
    }

    public function updateBacSi(UpdateBacSiRequest $request)
    {
        BacSi::find($request->id)->update([
            'ho_ten'                => $request->ho_ten,
            'email'                 => $request->email,
            'so_dien_thoai'         => $request->so_dien_thoai,
            'ngay_sinh'             => $request->ngay_sinh,
            'gioi_tinh'             => $request->gioi_tinh,
            'id_phong_kham'         => $request->id_phong_kham,
            'chuc_danh'             => $request->chuc_danh,
            'so_nam_kinh_nghiem'    => $request->so_nam_kinh_nghiem,
            'mo_ta'                 => $request->mo_ta,
            'kinh_nghiem_lam_viec'  => $request->kinh_nghiem_lam_viec,
            'qua_trinh_dao_tao'     => $request->qua_trinh_dao_tao,
            'chung_chi'             => $request->chung_chi,
            'thanh_tuu'             => $request->thanh_tuu,
            'thanh_vien_to_chuc'    => $request->thanh_vien_to_chuc,
            'tinh_trang'            => $request->tinh_trang,
            'hinh_anh'              => $request->hinh_anh,
        ]);
        if ($request->has('chuyen_khoa') && !empty($request->chuyen_khoa)) {
            BacSiChuyenNganh::where('id_bac_si', $request->id)->delete();
            $items = [];
            foreach ((array) $request->chuyen_khoa as $ck) {
                if ($ck !== null && $ck !== '') {
                    $items[] = [
                        'id_bac_si' => (int) $request->id,
                        'id_chuyen_khoa' => (int) $ck,
                    ];
                }
            }
            if (!empty($items)) {
                BacSiChuyenNganh::insert($items);
            }
        }

        return response()->json([
            'status'  => true,
            'message' => 'Cập nhật bác sĩ ' . $request->ho_ten . ' thành công'
        ]);
    }
    public function destroyBacSi(DeleteBacSiRequest $request)
    {
        try {
            $bacSi = BacSi::where('id', $request->id)->first();
            if (empty($bacSi)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Không tìm thấy bác sĩ'
                ], 404);
            }
            $bacSi->delete();
            return response()->json([
                'status' => true,
                'message' => 'Xóa bác sĩ ' . $bacSi->ho_ten . ' thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Có lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    public function changeStatusBacSi(ChangeStatusBacSiRequest $request)
    {
        $bacSi = BacSi::where('id', $request->id)->first();
        if (empty($bacSi)) {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy bác sĩ'
            ], 404);
        }
        $bacSi->update([
            'tinh_trang' => $bacSi->tinh_trang == 1 ? 0 : 1
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Đã cập nhật trạng thái cho bác sĩ ' . $bacSi->ho_ten . ' thành công'
        ]);
    }
    public function searchBacSi(Request $request)
    {
        $timKiem = trim($request->noi_dung_tim);
        $data = BacSi::where('ho_ten', 'like', '%' . $timKiem . '%')
            ->join('phong_khams', 'bac_sis.id_phong_kham', '=', 'phong_khams.id')
            ->join('bac_si_chuyen_nganhs', 'bac_sis.id', '=', 'bac_si_chuyen_nganhs.id_bac_si')
            ->join('chuyen_khoas', 'bac_si_chuyen_nganhs.id_chuyen_khoa', '=', 'chuyen_khoas.id')
            ->select(
                'bac_sis.id',
                'bac_sis.ho_ten',
                'bac_sis.email',
                'bac_sis.so_dien_thoai',
                'bac_sis.ngay_sinh',
                'bac_sis.gioi_tinh',
                'bac_sis.chuc_danh',
                'bac_sis.so_nam_kinh_nghiem',
                'bac_sis.mo_ta',
                'bac_sis.kinh_nghiem_lam_viec',
                'bac_sis.qua_trinh_dao_tao',
                'bac_sis.chung_chi',
                'bac_sis.thanh_tuu',
                'bac_sis.thanh_vien_to_chuc',
                'bac_sis.tinh_trang',
                'bac_sis.hinh_anh',
                'bac_sis.id_phong_kham',
                'phong_khams.ten_phong_kham',
                DB::raw("GROUP_CONCAT(chuyen_khoas.ten_chuyen_khoa SEPARATOR ', ') as list_chuyen_khoa")
            )
            ->orderBy('bac_sis.id', 'desc')
            ->groupBy(
                'bac_sis.id',
                'bac_sis.ho_ten',
                'bac_sis.email',
                'bac_sis.so_dien_thoai',
                'bac_sis.ngay_sinh',
                'bac_sis.gioi_tinh',
                'bac_sis.chuc_danh',
                'bac_sis.so_nam_kinh_nghiem',
                'bac_sis.mo_ta',
                'bac_sis.kinh_nghiem_lam_viec',
                'bac_sis.qua_trinh_dao_tao',
                'bac_sis.chung_chi',
                'bac_sis.thanh_tuu',
                'bac_sis.thanh_vien_to_chuc',
                'bac_sis.tinh_trang',
                'bac_sis.hinh_anh',
                'bac_sis.id_phong_kham',
                'phong_khams.ten_phong_kham'
            )
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Tìm kiếm bác sĩ thành công',
            'data' => $data
        ]);
    }

    // Login
    public function loginBacSi(Request $request)
    {
        $check = Auth::guard('bac_si')->attempt([
            'email'     => $request->email,
            'password'  => $request->password
        ]);
        if ($check) {
            $bacSi = Auth::guard('bac_si')->user();
            return response()->json([
                'status' => true,
                'message' => 'Đăng nhập thành công',
                'token' => $bacSi->createToken('token_bac_si')->plainTextToken,
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Tài khoản hoặc mật khẩu không đúng'
            ]);
        }
    }
    public function checkTokenBacSi(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if($user && $user instanceof \App\Models\BacSi) {
            return response()->json([
                'status'  => true,
                'ho_ten'  => $user->ho_ten,
            ]);
        }
        else{
            return response()->json([
                'status'  => false,
                'message' => 'Bạn cần đăng nhập hệ thống',
            ]);
        }
    }

    public function getDataBenhNhan(Request $request){
        $bacSi = Auth::guard('sanctum')->user();
        $data = BenhNhan::join('phieu_dat_lichs', 'benh_nhans.id', '=', 'phieu_dat_lichs.id_benh_nhan')
                        ->join('chi_tiet_dat_lichs', 'phieu_dat_lichs.id', '=', 'chi_tiet_dat_lichs.id_phieu_dat_lich')
                        ->join('bac_sis', 'chi_tiet_dat_lichs.id_bac_si','=','bac_sis.id')
                        ->select('benh_nhans.ho_ten', 'benh_nhans.so_dien_thoai','phieu_dat_lichs.ngay_dat_hen','benh_nhans.email', 'benh_nhans.ngay_sinh','benh_nhans.gioi_tinh','benh_nhans.dia_chi', )
                        ->where('bac_sis.id', $bacSi->id)
                        ->orderBy('benh_nhans.id', 'desc')
                        ->get();
        return response()->json([
            'status' => '1',
            'data'  => $data
        ]);
    }

    public function getLichSuKhamBenh(Request $request){
        $bacSi = Auth::guard('sanctum')->user();
        $data = ChiTietDatLich::join('phieu_dat_lichs', 'chi_tiet_dat_lichs.id_phieu_dat_lich', '=', 'phieu_dat_lichs.id')
                        ->join('chi_tiet_dat_lichs', 'phieu_dat_lichs.id', '=', 'chi_tiet_dat_lichs.id_phieu_dat_lich')
                        ->join('bac_sis', 'chi_tiet_dat_lichs.id_bac_si','=','bac_sis.id')
                        ->select('benh_nhans.ho_ten', 'benh_nhans.so_dien_thoai','phieu_dat_lichs.ngay_dat_hen','benh_nhans.email', 'benh_nhans.ngay_sinh','benh_nhans.gioi_tinh','benh_nhans.dia_chi', )
                        ->where('bac_sis.id', $bacSi->id)
                        ->orderBy('benh_nhans.id', 'desc')
                        ->get();
        return response()->json([
            'status' => '1',
            'data'  => $data
        ]);
    }
    
}

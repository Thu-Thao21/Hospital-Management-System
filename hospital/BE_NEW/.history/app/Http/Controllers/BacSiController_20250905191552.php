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
    public function getDataBenhNhan(Request $request){
        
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
}

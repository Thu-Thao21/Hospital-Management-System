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

class LichHenController extends Controller
{
    public function getLichHenData(Request $request)
    {
        $data = BenhNhan::join('phieu_dat_lichs', 'benh_nhans.id', '=', 'phieu_dat_lichs.id_benh_nhan')
                        ->join('chi_tiet_dat_lichs', 'phieu_dat_lichs.id', '=', 'chi_tiet_dat_lichs.id_phieu_dat_lich')
                        ->join('bac_sis','chi_tiet_dat_lichs.id_bac_si', '=', 'bac_sis.id')
                        ->select('bac_sis.id as id_bac_si', 'bac_sis.ho_ten as ht_bac_si', 'benh_nhans.ho_ten as ht_benh_nhan', 'benh_nhans.id as id_benh_nhan', 'phieu_dat_lichs.ngay_dat_hen', 'lich_lam_viecs.thoi_gian_bat_dau', 'lich_lam_viecs.thoi_gian_ket_thuc','phieu_dat_lichs.ly_do_kham','phieu_dat_lichs.tinh_trang')
                        ->get();   
        return response()->json([
            'status'  => true,
            'message' => 'Đã lấy dữ liệu thành công',
            'data'    => $data
        ]);
    }
    public function timKiemLichHen(Request $request)
    {

    }
    public function createLichHen(CreateLichHenRequest $request)
    {
       

        $data = PhieuDatLich::create([
            'id_benh_nhan'  => $request->id_benh_nhan,
            'ngay_dat_hen'  => $request->ngay_dat_hen,
            'ly_do_kham'    => $request->ly_do_kham
        ]);
        $data1 = ChiTietDatLich::create([
            'id_phieu_dat_lich' =>  $request->id_phieu_dat_lich,
            'id_bac_si'     => $request->id_bac_si,
            'thoi_gian_bat_dau' => $request->thoi_gian_bat_dau,
            'thoi_gian_ket_thuc'=> $request->thoi_gian_ket_thuc
        ]);
        return response()->json([
            'status'  => true,
            'message' => 'Đã thêm mới thành công',
            'data'    => $data,
            'data1'   => $data1
        ]);
    }
    public function xacNhanLichHen(XacNhanLichHenRequest $request)
    {

    }
    public function hoanThanhLichHen(HoanThanhLichHenRequest $request)
    {

    }
    public function huyLichHen(HuyLichHenRequest $request)
    {

    }
    public function changeStatusLichHen(Request $request)
    {

    }
}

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
                        ->join('bac_sis', 'chi_tiet_dat_lichs.id_bac_si', '=', 'bac_sis.id')
                        ->select('benh_nhans.id','benh_nhans.ho_ten as ht_benhNhan', 'phieu_dat_lichs.ngay_dat_hen', 'phieu_dat_lichs.ly_do_kham', 'bac_sis.ho_ten as ht_bs','phieu_dat_lichs.tinh_trang','chi_tiet_dat_lichs.thoi_gian_bat_dau','chi_tiet_dat_lichs.thoi_gian_ket_thuc')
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
        $benhnhan = BenhNhan::where('ho_ten',$request->ho_ten_benh_nhan)->first();
        $bacsi = BacSi::where('ho_ten',$request->ho_ten_bac_si)->first();

        $data = PhieuDatLich::firstOrcreate([
            'id_benh_nhan'  => $benhnhan->id,
            'ngay_dat_hen'  => $request->ngay_dat_hen,
            'ly_do_kham'    => $request->ly_do_kham
        ]);
        $data1 = ChiTietDatLich::firstOrcreate([
            'id_phieu_dat_lich' =>  $data->id,
            'id_bac_si'     => $bacsi->id,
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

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
//         SELECT benh_nhans.ho_ten as ht_benhNhan, phieu_dat_lichs.ngay_dat_hen, phieu_dat_lichs.ly_do_kham, bac_sis.ho_ten as ht_bs
// FROM benh_nhans JOIN phieu_dat_lichs ON benh_nhans.id = phieu_dat_lichs.id_benh_nhan
// JOIN chi_tiet_dat_lichs ON phieu_dat_lichs.id = chi_tiet_dat_lichs.id_phieu_dat_lich
// JOIN bac_sis ON chi_tiet_dat_lichs.id_bac_si = bac_sis.id
        $data = BenhNhan::join('phieu_dat_lichs', 'benh_nhans.id', '=', 'phieu_dat_lichs.id_benh_nhan')
                        ->join('chi_tiet_dat_lichs', 'phieu_dat_lichs.id', '=', 'chi_tiet_dat_lichs.id_phieu_dat_lich')
                        ->join('bac_sis', 'chi_tiet_dat_lichs.id_bac_si', '=', 'bac_sis.id')
                        ->select('benh_nhans.ho_ten as ht_benhNhan', 'phieu_dat_lichs.ngay_dat_hen', 'phieu_dat_lichs.ly_do_kham', 'bac_sis.ho_ten as ht_bs')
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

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
        $data = BenhNhan::join()
                        ->get();   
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

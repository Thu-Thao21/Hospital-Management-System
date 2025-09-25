<?php

namespace App\Http\Controllers;

use App\Models\BacSi;
use App\Models\LichLamViec;
use Illuminate\Http\Request;

class LichLamViecController extends Controller
{
    public function getNgayLamViecBacSi(Request $request,$id)
    {
        $data = LichLamViec::where('lich_lam_viecs.id_bac_si', '=',$id)->get();
        return response()->json([
            'data'  =>$data,
            'status'    => true
        ]);
    }
}

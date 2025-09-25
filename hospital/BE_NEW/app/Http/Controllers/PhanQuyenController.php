<?php

namespace App\Http\Controllers;

use App\Models\PhanQuyen;
use App\Models\ChucNang;

class PhanQuyenController extends Controller
{
    public function getDataChucNang()
    {
        $data = ChucNang::all();
        return response()->json([
            'data' => $data,
        ]);
    }
    public function getData($id_chuc_vu)
    {
        $data = PhanQuyen::where('id_chuc_vu', $id_chuc_vu)
            ->join('chuc_nangs', 'phan_quyens.id_chuc_nang', 'chuc_nangs.id')
            ->join('chuc_vus', 'phan_quyens.id_chuc_vu', 'chuc_vus.id')
            ->select('phan_quyens.*', 'chuc_nangs.ten_chuc_nang', 'chuc_vus.ten_chuc_vu')
            ->get();
        return response()->json([
            'data' => $data,
        ]);
    }
}

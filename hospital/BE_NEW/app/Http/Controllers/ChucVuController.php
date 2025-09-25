<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateChucVuRequest;
use App\Models\ChucVu;
use Illuminate\Http\Request;

class ChucVuController extends Controller
{
    public function getData()
    {
        $chucvu = ChucVu::all();
        return response()->json([
            'status' => true,
            'message' => 'Lấy dữ liệu thành công',
            'data' => $chucvu
        ]);
    }
    public function store(CreateChucVuRequest $request){
        ChucVu::create([
            'ten_chuc_vu'        => $request->ten_chuc_vu,
        ]);
        return response()->json([
            'status'    => true,
            'message' => 'Thêm mới chức vụ '. $request->ten_chuc_vu . ' thành công',
        ]);
    }
    public function destroyChucVu(Request $request, $id)
    {
        ChucVu::find($id)->delete();
        return response()->json([
            'status'=> true,
            'message'=> 'Đã xoá chức vụ thành công',
        ]);
    }
    public function updateChucVu(Request $request, $id)
    {
        ChucVu::find($id)-> update([
            'ten_chuc_vu'        => $request->ten_chuc_vu,
        ]);
        return response()->json([
            'status'=> true,
            'message'=> 'Đã cập nhật chức vụ thành công',
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangeStatusBacSiRequest;
use App\Http\Requests\ChangeStatusChuyenKhoaRequest;
use App\Http\Requests\CreateChuyenKhoaRequest;
use App\Http\Requests\DeleteChuyenKhoaRequest;
use App\Http\Requests\UpdateChuyenKhoaRequest;
use App\Models\ChuyenKhoa;
use App\Models\BacSiChuyenNganh;
use App\Models\ChuyenNganh;
use Illuminate\Http\Request;

class ChuyenKhoaController extends Controller
{
    public function storeChuyenKhoa(CreateChuyenKhoaRequest $request)
    {
        ChuyenKhoa::create([
            'ten_chuyen_khoa'   => $request->ten_chuyen_khoa,
            'mo_ta'             => $request->mo_ta,
            'tinh_trang'        => $request->tinh_trang,
        ]);
        return response()->json([
            'status'    => true,
            'message' => 'Thêm mới chuyên khoa '. $request->ten_chuyen_khoa . ' thành công',
        ]);
    }
    public function destroyChuyenKhoa(DeleteChuyenKhoaRequest $request)
    {
       ChuyenKhoa::find($request->id) -> delete();
       return response()->json([
        'status'    => true,
        'message' => 'Đã xoá chuyên khoa ' . $request->ten_chuyen_khoa . ' thành công',
    ]);
    }
    public function updateChuyenKhoa(UpdateChuyenKhoaRequest $request)
    {
        $chuyen_khoa = ChuyenKhoa::find($request->id);
        $chuyen_khoa -> update([
            'ten_chuyen_khoa'   => $request->ten_chuyen_khoa,
            'mo_ta'             => $request->mo_ta,
            'tinh_trang'        => $request->tinh_trang,
        ]);
        return response()->json([
            'status'    => true,
            'message' => 'Đã cập nhật chuyên khoa ' . $request->ten_chuyen_khoa . ' thành công',
        ]);
    }
    public function getDataChuyenKhoa()
    {
        $data_chuyen_khoa = ChuyenKhoa::all();
        return response()->json([
            'status' => true,
            'message' => 'Lấy dữ liệu chuyên khoa thành công',
            'data' => $data_chuyen_khoa
        ]);
    }
    public function searchChuyenKhoa(Request $request)
    {
        $data_chuyen_khoa = ChuyenKhoa::where('ten_chuyen_khoa', 'like', '%' . $request->ten_chuyen_khoa . '%')->get();
        return response()->json([
            'status' => true,
            'message' => 'Lấy dữ liệu chuyên khoa thành công',
            'data' => $data_chuyen_khoa
        ]);
    }
    public function changeStatusChuyenKhoa(ChangeStatusChuyenKhoaRequest $request)
    {
        $new_tinh_trang = !$request->tinh_trang;
        ChuyenKhoa::find($request->id)->update([
            'tinh_trang' => $new_tinh_trang,
        ]);
        return response()->json([
            'status'    => true,
            'message' => 'Đã cập nhật trạng thái chuyên khoa ' . $request->ten_chuyen_khoa . ' thành công',
        ]);
    }

}


<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BacSiController;
use App\Http\Controllers\BenhNhanController;
use App\Http\Controllers\ChucVuController;
use App\Http\Controllers\ChuyenKhoaController;
use App\Http\Controllers\ChuyenNganhController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\HoSoBenhAnController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\LichHenController;
use App\Http\Controllers\LichLamViecController;
use App\Http\Controllers\PhanQuyenController;
use App\Http\Controllers\PhieuDatLichController;
use App\Http\Controllers\PhongKhamController;
use App\Http\Controllers\ThongKeController;
use App\Models\PhongKham;
use Illuminate\Support\Facades\Route;

 Route::post('/admin/login', [AdminController::class, 'loginAdmin']);
 Route::post('/bac-si/login', [BacSiController::class, 'loginBacSi']);
// API ADMIN
Route::group(['prefix' => 'admin', 'middleware' => 'adminMiddle' ], function () {
    //admin đăng nhập
    // check token
    Route::get('/check-token', [AdminController::class, 'checkTokenAdmin']);
    // Profile
    Route::get('profile/data', [AdminController::class, 'getProfile']);
    // CHỨC VỤ
    Route::get('/chuc-vu/data', [ChucVuController::class, 'getData']);
    Route::post('/chuc-vu/create', [ChucVuController::class, 'store']);
    Route::delete('/chuc-vu/delete/{id}', [ChucVuController::class, 'destroyChucVu']);
    Route::put('/chuc-vu/update/{id}', [ChucVuController::class, 'updateChucVu']);
    // CHỨC NĂNG
    Route::get('/chuc-nang/data', [PhanQuyenController::class, 'getDataChucNang']);
    // PHÂN QUYỀN
    Route::get('/phan-quyen/data/{id_chuc_vu}', [PhanQuyenController::class, 'getData']);


    // Quản lý Nhân viên
    Route::get('/nhan-vien/data', [AdminController::class, 'getDataNhanVien']);
    Route::post('/nhan-vien/search', [AdminController::class, 'searchNhanVien']);
    Route::post('/nhan-vien/create', [AdminController::class, 'storeNhanVien']);
    Route::post('/nhan-vien/delete', [AdminController::class, 'destroyNhanVien']);
    Route::post('/nhan-vien/update', [AdminController::class, 'updateNhanVien']);
    Route::post('/nhan-vien/change-status', [AdminController::class, 'changeStatusNhanVien']);

    // Quản lý bệnh nhân
    Route::get('/benh-nhan/data', [BenhNhanController::class, 'getDataBenhNhan']);
    Route::post('/benh-nhan/create', [BenhNhanController::class, 'storeBenhNhan']);
    Route::post('/benh-nhan/delete', [BenhNhanController::class, 'destroyBenhNhan']);
    Route::post('/benh-nhan/update', [BenhNhanController::class, 'updateBenhNhan']);
    Route::post('/benh-nhan/change-status', [BenhNhanController::class, 'changeStatusBenhNhan']);
    Route::post('/benh-nhan/search', [BenhNhanController::class, 'searchBenhNhan']);
    Route::post('/benh-nhan/chi-tiet-lich-su-kham/{id}', [BenhNhanController::class, 'lichSuKhamBenhById']);


    // Quản lý hồ sơ bệnh án
    Route::get('/ho-so-benh-an/data', [HoSoBenhAnController::class, 'getDataHoSoBenhAn']);
    Route::post('/ho-so-benh-an/tim-kiem', [HoSoBenhAnController::class, 'timKiemHoSoBenhAn']);
    Route::post('/ho-so-benh-an/create', [HoSoBenhAnController::class, 'createHoSoBenhAn']);
    Route::post('/ho-so-benh-an/update', [HoSoBenhAnController::class, 'updateHoSoBenhAn']);
    Route::post('/ho-so-benh-an/delete', [HoSoBenhAnController::class, 'deleteHoSoBenhAn']);
    Route::post('/ho-so-benh-an/change-status', [HoSoBenhAnController::class, 'changeStatusHoSoBenhAn']);
    //---với api này thì hồ sơ bệnh án chỉ có thể xem chứ không thể đổi trạng thái của hồ sơ nên chưa sửa, đợi làm sau--\\

    // Quản lý lịch hẹn
    Route::get('/lich-hen/data', [LichHenController::class, 'getLichHenData']);
    Route::post('/lich-hen/tim-kiem', [LichHenController::class, 'timKiemLichHen']);
    Route::post('/lich-hen/hoan-thanh', [LichHenController::class, 'hoanThanhLichHen']);
    Route::post('/lich-hen/create', [LichHenController::class, 'createLichHen']);
    Route::post('/lich-hen/xac-nhan', [LichHenController::class, 'xacNhanLichHen']);
    Route::post('/lich-hen/huy', [LichHenController::class, 'huyLichHen']);
    Route::post('/lich-hen/change-status', [LichHenController::class, 'changeStatusLichHen']);


    // Quản lý lịch làm việc
    Route::post('/lich-lam-viec/data/{id_bac_si}', [LichLamViecController::class, 'getNgayLamViecBacSi']);



    // Quản lý bác sĩ
    Route::get('/bac-si/data', [BacSiController::class, 'getDataBacSi']);
    Route::post('/bac-si/create', [BacSiController::class, 'storeBacSi']);
    Route::post('/bac-si/update', [BacSiController::class, 'updateBacSi']);
    Route::post('/bac-si/delete', [BacSiController::class, 'destroyBacSi']);
    Route::post('/bac-si/search', [BacSiController::class, 'searchBacSi']);
    Route::post('/bac-si/change-status', [BacSiController::class, 'changeStatusBacSi']);



    /////////////////////////////////
    // Quản lý phòng khám
    Route::get('/phong-kham/data', [PhongKhamController::class, 'getDataPhongKham']);
    Route::post('/phong-kham/search', [PhongKhamController::class, 'searchPhongKham']);
    Route::post('/phong-kham/create', [PhongKhamController::class, 'storePhongKham']);
    Route::post('/phong-kham/delete ', [PhongKhamController::class, 'destroyPhongKham']);
    Route::post('/phong-kham/update', [PhongKhamController::class, 'updatePhongKham']);
    Route::post('/phong-kham/change-status', [PhongKhamController::class, 'changeStatusPhongKham']);


    // Quản lý chuyên khoa
    Route::get('/chuyen-khoa/data', [ChuyenKhoaController::class, 'getDataChuyenKhoa']);
    Route::post('/chuyen-khoa/search', [ChuyenKhoaController::class, 'searchChuyenKhoa']);
    Route::post('/chuyen-khoa/create', [ChuyenKhoaController::class, 'storeChuyenKhoa']);
    Route::post('/chuyen-khoa/delete', [ChuyenKhoaController::class, 'destroyChuyenKhoa']);
    Route::post('/chuyen-khoa/update', [ChuyenKhoaController::class, 'updateChuyenKhoa']);
    Route::post('/chuyen-khoa/change-status', [ChuyenKhoaController::class, 'changeStatusChuyenKhoa']);





    //THỐNG KÊ
    Route::get('thong-ke/tong-quan', [AdminController::class, 'getTongQuan']);
    Route::get('thong-ke/lich-hen-theo-khoa/{begin}/{end}', [AdminController::class, 'getLichHenTheoKhoa']);
    Route::get('thong-ke/lich-hen-theo-bac-si/{begin}/{end}', [AdminController::class, 'getLichHenTheoBacSi']);
    Route::get('thong-ke/benh-nhan-theo-bac-si/{begin}/{end}', [AdminController::class, 'getBenhNhanTheoBacSi']);


});
// API BAC SI
Route::group(['prefix' => 'bac-si', 'middleware' => 'bacsiMiddle'], function () {
    // Login
    Route::post('/login', [BacSiController::class, 'loginBacSi']);
    Route::get('/check-token', [BacSiController::class, 'checkTokenBacSi']);

     // Quản Lý Bệnh Nhân
     Route::get('/benh-nhan/data', [BacSiController::class, 'getDataBenhNhan']);
     Route::post('/benh-nhan/lich-su-kham', [BacSiController::class, 'getLichSuKhamBenh']);
     Route::post('/benh-nhan/tim-kiem', [BacSiController::class, 'timKiemBenhNhan']);




});


// API BENH NHAN
Route::group(['prefix' => 'benh-nhan'], function () {
    // Profile
    Route::get('profile/data', [BenhNhanController::class, 'getProfile']);
    // Check token
    Route::get('/check-token', [BenhNhanController::class, 'checkTokenBenhNhan']);
    // Đăng nhập
    Route::post('/login', [BenhNhanController::class, 'loginBenhNhan']);



});

// API CLIENT
Route::get('/home-page/data', [HomePageController::class, 'homePageData']);
Route::get('/client/chuyen-khoa/data', [HomePageController::class, 'getChuyenKhoaClient']);
Route::get('/client/chuyen-khoa/chi-tiet/{id}', [HomePageController::class, 'getChuyenKhoaClientById']);
Route::get('/client/bac-si/data', [HomePageController::class, 'getBacSiClient']);
Route::get('/client/bac-si/chi-tiet/{id}', [HomePageController::class, 'getBacSiClientByIds']);
Route::post('/client/dang-ky', [BenhNhanController::class, 'dangky']);







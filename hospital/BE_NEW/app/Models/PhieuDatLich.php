<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhieuDatLich extends Model
{
    protected $table = 'phieu_dat_lichs';
    protected $fillable = [
        'id_benh_nhan',
        'ngay_dat_hen',
        'ly_do_kham',
        'tinh_trang',
    ];
    const TINH_TRANG_CHO_XAC_NHAN = 0;
    const TINH_TRANG_DA_XAC_NHAN = 1;
    const TINH_TRANG_DA_HUY = 2;
    const TINH_TRANG_DA_THANH_CONG = 3;


}

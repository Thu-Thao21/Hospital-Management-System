<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChucVuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chuc_vus')->truncate();
        DB::table('chuc_vus')->insert([
            [
                'id'         => 1,
                'ten_chuc_vu' => 'Super Admin',
                'tinh_trang' => 1,
            ],
            [
                'id'         => 2,
                'ten_chuc_vu' => 'Quản lý nhân sự',
                'tinh_trang' => 1,
            ],
            [
                'id'         => 3,
                'ten_chuc_vu' => 'Quản lý phòng khám',
                'tinh_trang' => 1,
            ],
            [
                'id'         => 4,
                'ten_chuc_vu' => 'Quản lý chuyên môn',
                'tinh_trang' => 1,
            ],
            [
                'id'         => 5,
                'ten_chuc_vu' => 'Quản lý lịch hẹn',
                'tinh_trang' => 1,
            ],
            [
                'id'         => 6,
                'ten_chuc_vu' => 'Quản lý hồ sơ bệnh án',
                'tinh_trang' => 1,
            ],
            [
                'id'         => 7,
                'ten_chuc_vu' => 'Nhân viên lễ tân',
                'tinh_trang' => 1,
            ],
            [
                'id'         => 8,
                'ten_chuc_vu' => 'Nhân viên y tế',
                'tinh_trang' => 1,
            ],
        ]);
    }
}

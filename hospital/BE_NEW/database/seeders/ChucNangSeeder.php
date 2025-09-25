<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChucNangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chuc_nangs')->truncate();
        DB::table('chuc_nangs')->insert([
            // Quản lý hệ thống
            ['id' => 1, 'ten_chuc_nang' => 'Quản lý tài khoản admin'],
            ['id' => 2, 'ten_chuc_nang' => 'Quản lý chức vụ'],
            ['id' => 3, 'ten_chuc_nang' => 'Quản lý phân quyền'],

            // Quản lý nhân sự
            ['id' => 4, 'ten_chuc_nang' => 'Quản lý nhân viên'],
            ['id' => 5, 'ten_chuc_nang' => 'Quản lý bác sĩ'],
            ['id' => 6, 'ten_chuc_nang' => 'Quản lý bệnh nhân'],

            // Quản lý cơ sở vật chất
            ['id' => 7, 'ten_chuc_nang' => 'Quản lý phòng khám'],

            // Quản lý chuyên môn
            ['id' => 8, 'ten_chuc_nang' => 'Quản lý chuyên khoa'],
            ['id' => 9, 'ten_chuc_nang' => 'Quản lý chuyên ngành bác sĩ'],

            // Quản lý lịch hẹn và khám bệnh
            ['id' => 10, 'ten_chuc_nang' => 'Quản lý lịch hẹn khám bệnh'],
            ['id' => 11, 'ten_chuc_nang' => 'Quản lý hồ sơ bệnh án'],
            ['id' => 12, 'ten_chuc_nang' => 'Quản lý lịch làm việc bác sĩ'],

            // Thống kê & Báo cáo
            ['id' => 13, 'ten_chuc_nang' => 'Xem thống kê tổng quan'],
            ['id' => 14, 'ten_chuc_nang' => 'Xem thống kê chi tiết'],
            ['id' => 15, 'ten_chuc_nang' => 'Báo cáo doanh thu'],
            ['id' => 16, 'ten_chuc_nang' => 'Báo cáo bệnh nhân'],

            // Cấu hình hệ thống
            ['id' => 17, 'ten_chuc_nang' => 'Quản lý slide banner'],
            ['id' => 18, 'ten_chuc_nang' => 'Cấu hình hệ thống'],
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhanQuyenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('phan_quyens')->truncate();

        // Super Admin - có tất cả các quyền
        DB::table('phan_quyens')->insert([
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 1],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 2],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 3],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 4],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 5],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 6],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 7],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 8],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 9],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 10],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 11],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 12],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 13],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 14],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 15],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 16],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 17],
            ['id_chuc_vu' => 1, 'id_chuc_nang' => 18],
        ]);

        // Quản lý nhân sự - quản lý nhân viên, bác sĩ, bệnh nhân
        DB::table('phan_quyens')->insert([
            ['id_chuc_vu' => 2, 'id_chuc_nang' => 4],
            ['id_chuc_vu' => 2, 'id_chuc_nang' => 5],
            ['id_chuc_vu' => 2, 'id_chuc_nang' => 6],
            ['id_chuc_vu' => 2, 'id_chuc_nang' => 13],
            ['id_chuc_vu' => 2, 'id_chuc_nang' => 14],
            ['id_chuc_vu' => 2, 'id_chuc_nang' => 15],
            ['id_chuc_vu' => 2, 'id_chuc_nang' => 16],
        ]);

        // Quản lý phòng khám - quản lý phòng khám và xem thống kê
        DB::table('phan_quyens')->insert([
            ['id_chuc_vu' => 3, 'id_chuc_nang' => 7],
            ['id_chuc_vu' => 3, 'id_chuc_nang' => 13],
            ['id_chuc_vu' => 3, 'id_chuc_nang' => 14],
            ['id_chuc_vu' => 3, 'id_chuc_nang' => 15],
            ['id_chuc_vu' => 3, 'id_chuc_nang' => 16],
            ['id_chuc_vu' => 3, 'id_chuc_nang' => 17],
            ['id_chuc_vu' => 3, 'id_chuc_nang' => 18],
        ]);

        // Quản lý chuyên môn - quản lý chuyên khoa, chuyên ngành
        DB::table('phan_quyens')->insert([
            ['id_chuc_vu' => 4, 'id_chuc_nang' => 8],
            ['id_chuc_vu' => 4, 'id_chuc_nang' => 9],
            ['id_chuc_vu' => 4, 'id_chuc_nang' => 13],
            ['id_chuc_vu' => 4, 'id_chuc_nang' => 14],
            ['id_chuc_vu' => 4, 'id_chuc_nang' => 15],
            ['id_chuc_vu' => 4, 'id_chuc_nang' => 16],
        ]);

        // Quản lý lịch hẹn - quản lý lịch hẹn và lịch làm việc
        DB::table('phan_quyens')->insert([
            ['id_chuc_vu' => 5, 'id_chuc_nang' => 10],
            ['id_chuc_vu' => 5, 'id_chuc_nang' => 12],
            ['id_chuc_vu' => 5, 'id_chuc_nang' => 13],
            ['id_chuc_vu' => 5, 'id_chuc_nang' => 14],
            ['id_chuc_vu' => 5, 'id_chuc_nang' => 15],
            ['id_chuc_vu' => 5, 'id_chuc_nang' => 16],
        ]);

        // Quản lý hồ sơ bệnh án - quản lý hồ sơ và xem thống kê
        DB::table('phan_quyens')->insert([
            ['id_chuc_vu' => 6, 'id_chuc_nang' => 11],
            ['id_chuc_vu' => 6, 'id_chuc_nang' => 13],
            ['id_chuc_vu' => 6, 'id_chuc_nang' => 14],
            ['id_chuc_vu' => 6, 'id_chuc_nang' => 15],
            ['id_chuc_vu' => 6, 'id_chuc_nang' => 16],
        ]);

        // Nhân viên lễ tân - xem lịch hẹn và thống kê cơ bản
        DB::table('phan_quyens')->insert([
            ['id_chuc_vu' => 7, 'id_chuc_nang' => 10],
            ['id_chuc_vu' => 7, 'id_chuc_nang' => 13],
            ['id_chuc_vu' => 7, 'id_chuc_nang' => 14],
        ]);

        // Nhân viên y tế - xem hồ sơ bệnh án và thống kê cơ bản
        DB::table('phan_quyens')->insert([
            ['id_chuc_vu' => 8, 'id_chuc_nang' => 11],
            ['id_chuc_vu' => 8, 'id_chuc_nang' => 13],
            ['id_chuc_vu' => 8, 'id_chuc_nang' => 14],
        ]);
    }
}

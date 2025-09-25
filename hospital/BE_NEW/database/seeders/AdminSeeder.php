<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('admins')->truncate();
        DB::table('admins')->insert([
            [
                'id' => 1,
                'ho_ten' => 'Nguyễn Quốc Long',
                'email' => 'quoclongdng@gmail.com',
                'password' => bcrypt('123456'),
                'so_dien_thoai' => '0987654321',
                'hinh_anh' => 'https://dzfullstack.com/logo.png',
                'id_chuc_vu' => 1,
                'tinh_trang' => 1,
            ],
            [
                'id' => 2,
                'ho_ten' => 'Lê Thanh Trường',
                'email' => 'truonglt@gmail.com',
                'password' => bcrypt('123456'),
                'so_dien_thoai' => '1234567890',
                'hinh_anh' => 'https://dzfullstack.com/logo.png',
                'id_chuc_vu' => 2,
                'tinh_trang' => 1,
            ],
            [
                'id' => 3,
                'ho_ten' => 'Võ Văn Việt',
                'email' => 'vovanviet@gmail.com',
                'password' => bcrypt('123456'),
                'so_dien_thoai' => '1234567890',
                'hinh_anh' => 'https://dzfullstack.com/logo.png',
                'id_chuc_vu' => 3,
                'tinh_trang' => 1,
            ],
            [
                'id' => 4,
                'ho_ten' => 'Nguyễn Văn Nhân',
                'email' => 'nguyenvannhan@gmail.com',
                'password' => bcrypt('123456'),
                'so_dien_thoai' => '1234567890',
                'hinh_anh' => 'https://dzfullstack.com/logo.png',
                'id_chuc_vu' => 4,
                'tinh_trang' => 1,
            ],
        ]);
    }
}

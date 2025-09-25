<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LichLamViecSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('lich_lam_viecs')->truncate();
        $batch = [];
        $ngayBatDau = Carbon::create(2025, 8, 29);
        $ngayKetThuc = Carbon::create(2025, 9, 12);

        for ($doctorId = 1; $doctorId <= 15; $doctorId++) {
            for ($date = $ngayBatDau->copy(); $date->lte($ngayKetThuc); $date->addDay()) {
                $startTime = Carbon::createFromTime(8, 0, 0);
                $endTime = Carbon::createFromTime(13, 0, 0);

                while ($startTime->lt($endTime)) {
                    $batch[] = [
                        'id_bac_si' => $doctorId,
                        'ngay_lam_viec' => $date->toDateString(),
                        'thoi_gian_bat_dau' => $startTime->format('H:i:s'),
                        'thoi_gian_ket_thuc' => $startTime->copy()->addMinutes(30)->format('H:i:s'),
                    ];
                    if (count($batch) >= 5000) {
                        DB::table('lich_lam_viecs')->insert($batch);
                        $batch = [];
                    }
                    $startTime->addMinutes(30);
                }
            }
        }

        if (!empty($batch)) {
            DB::table('lich_lam_viecs')->insert($batch);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuotaStandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("tbl_quota_stand")->insert(
            [
                ['kd_stand' => 'FT', 'kuota' => 50],
                ['kd_stand' => 'LK', 'kuota' => 30],
            ]
        );
    }
}

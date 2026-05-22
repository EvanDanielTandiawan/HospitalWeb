<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConsultationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('consultations')->insert([
            [
                'member_id'  => 1,
                'doctor_id'  => 1,
                'service_id' => 1,
                'schedule'   => '2025-04-10 09:00:00',
                'status'     => 'confirmed',
                'notes'      => 'Keluhan demam dan batuk',
            ],
            [
                'member_id'  => 2,
                'doctor_id'  => 2,
                'service_id' => 3,
                'schedule'   => '2025-04-11 10:00:00',
                'status'     => 'pending',
                'notes'      => 'Kontrol rutin jantung',
            ],
            [
                'member_id'  => 3,
                'doctor_id'  => 1,
                'service_id' => 2,
                'schedule'   => '2025-04-12 14:00:00',
                'status'     => 'done',
                'notes'      => 'Pemeriksaan sudah selesai',
            ],
        ]);
    }
}

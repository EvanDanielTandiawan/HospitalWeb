<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->insert([
            [
                'service_name' => 'Konsultasi Online',
                'description'  => 'Konsultasi via chat dengan dokter',
                'availability' => '08:00 - 20:00',
                'price'        => 50000,
                'category_id'  => 1
            ],
            [
                'service_name' => 'Konsultasi Tatap Muka',
                'description'  => 'Konsultasi langsung di klinik',
                'availability' => '10:00 - 19:00',
                'price'        => 150000,
                'category_id'  => 1
            ],
            [
                'service_name' => 'Konsultasi Spesialis Jantung',
                'description'  => 'Konsultasi dengan dokter spesialis jantung',
                'availability' => '08:00 - 15:00',
                'price'        => 300000,
                'category_id'  => 2
            ],
            [
                'service_name' => 'Cek Darah Lengkap',
                'description'  => 'Pemeriksaan darah lengkap di laboratorium',
                'availability' => '14:00 - 18:00',
                'price'        => 200000,
                'category_id'  => 3
            ],
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('doctors')->insert([
            [
                'name'           => 'Dr. Andi Santoso',
                'specialization' => 'Dokter Umum',
                'phone'          => '081234567890',
                'bio'            => 'Berpengalaman 10 tahun di bidang kesehatan umum',
                'category_id'    => 1,
            ],
            [
                'name'           => 'Dr. Siti Rahayu',
                'specialization' => 'Spesialis Jantung',
                'phone'          => '081234567891',
                'bio'            => 'Spesialis jantung dengan pengalaman 15 tahun',
                'category_id'    => 2,
            ],
            [
                'name'           => 'Dr. Budi Hartono',
                'specialization' => 'Dokter Umum',
                'phone'          => '081234567892',
                'bio'            => 'Berpengalaman 8 tahun di bidang kesehatan umum',
                'category_id'    => 1,
            ],
        ]);
    }
}

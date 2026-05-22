<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('members')->insert([
            [
                'name'       => 'Wahyu Cihuy',
                'email'      => 'wahyu@example.com',
                'phone'      => '081231231312',
                'birth_date' => '1990-01-15',
                'address'    => 'Jl. Merdeka No. 123, Surabaya',
            ],
            [
                'name'       => 'Beng Smith',
                'email'      => 'beng@example.com',
                'phone'      => '082387651492',
                'birth_date' => '1995-05-20',
                'address'    => 'Jl. Pahlawan No. 45, Surabaya',
            ],
            [
                'name'       => 'Budi Bitcoin',
                'email'      => 'budi@example.com',
                'phone'      => '081749912931',
                'birth_date' => '1988-11-30',
                'address'    => 'Jl. Diponegoro No. 78, Surabaya',
            ],
        ]);
    }
}

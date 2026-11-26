<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('positions')->insert([
            ['nama_jabatan' => 'Dokter Umum'],
            ['nama_jabatan' => 'Dokter Spesialis'],
            ['nama_jabatan' => 'Perawat'],
            ['nama_jabatan' => 'Bidan'],
            ['nama_jabatan' => 'Apoteker'],
            ['nama_jabatan' => 'Staff'],
        ]);
    }
}
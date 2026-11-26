<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('units')->insert([
            ['kode_unit' => 'IGD', 'nama_unit' => 'Instalasi Gawat Darurat'],
            ['kode_unit' => 'ICU', 'nama_unit' => 'Intensive Care Unit'],
            ['kode_unit' => 'OK',  'nama_unit' => 'Kamar Operasi'],
            ['kode_unit' => 'LAB', 'nama_unit' => 'Laboratorium'],
            ['kode_unit' => 'RAD', 'nama_unit' => 'Radiologi'],
            ['kode_unit' => 'FAR', 'nama_unit' => 'Farmasi'],
            ['kode_unit' => 'SDM', 'nama_unit' => 'Sumber Daya Manusia'],
        ]);
    }
}
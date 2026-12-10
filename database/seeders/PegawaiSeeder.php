<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        Pegawai::truncate();

        Pegawai::create([
            'nama_pegawai' => 'Andi',
            'jabatan' => 'Manager'
        ]);

        Pegawai::create([
            'nama_pegawai' => 'Budi',
            'jabatan' => 'Staf'
        ]);
    }
}

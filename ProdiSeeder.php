<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use App\Models\Prodi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prodi = [
            [
                'nama_prodi' => 'Teknik Informatika',
                'alias_prodi' => 'TI',
                'nama_kaprodi' => 'Dr. Ir. Budi Santoso, M.Kom',
                'fakultas_id' => 1
            ],
            [
                'nama_prodi' => 'Sistem Informasi',
                'alias_prodi' => 'SI',
                'nama_kaprodi' => 'Dr. Ir. Budi Santoso, M.Kom',
                'fakultas_id' => 1
            ],
        ];

        foreach ($prodi as $data) {
        $data['fakultas_id'] = Fakultas::inRandomOrder($data)->first()->id;

            Prodi::create($data);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FakultasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fakultas = [
            [
                'nama_fakultas' => 'Fakultas Ilmu Komputer',
                'alias_fakultas' => 'FIK',
                'nama_dekan' => 'Dr. Ir. Budi Santoso, M.Kom'
            ],
            [
                'nama_fakultas' => 'Fakultas Ekonomi',
                'alias_fakultas' => 'FE',
                'nama_dekan' => 'Dr. John Doe, M.A.'
            ],
            [
                'nama_fakultas' => 'Fakultas Teknik',
                'alias_fakultas' => 'FT',
                'nama_dekan' => 'Dr. Jane Smith, P.h.D.'
            ],
        ];
        foreach ($fakultas as $faklutas) {
            Fakultas::create($faklutas);
        }
    }
}

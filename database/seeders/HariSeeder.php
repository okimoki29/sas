<?php

namespace Database\Seeders;

use App\Models\Hari;
use Illuminate\Database\Seeder;

class HariSeeder extends Seeder
{
    public function run(): void
    {
        $dataHari = [
            [
                'nama_hari' => 'Senin',
                'urutan_hari' => 1,
                'is_aktif' => true,
            ],
            [
                'nama_hari' => 'Selasa',
                'urutan_hari' => 2,
                'is_aktif' => true,
            ],
            [
                'nama_hari' => 'Rabu',
                'urutan_hari' => 3,
                'is_aktif' => true,
            ],
            [
                'nama_hari' => 'Kamis',
                'urutan_hari' => 4,
                'is_aktif' => true,
            ],
            [
                'nama_hari' => 'Jumat',
                'urutan_hari' => 5,
                'is_aktif' => true,
            ],
            [
                'nama_hari' => 'Sabtu',
                'urutan_hari' => 6,
                'is_aktif' => false,
            ],
        ];

        foreach ($dataHari as $item) {
            Hari::updateOrCreate(
                ['nama_hari' => $item['nama_hari']],
                [
                    'urutan_hari' => $item['urutan_hari'],
                    'is_aktif' => $item['is_aktif'],
                ]
            );
        }
    }
}
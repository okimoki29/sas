<?php

namespace Database\Seeders;

use App\Models\JamPelajaran;
use Illuminate\Database\Seeder;

class JamPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $dataJamPelajaran = [
            [
                'nomor_jam' => 1,
                'jam_mulai' => '07:00:00',
                'jam_selesai' => '07:45:00',
                'is_aktif' => true,
            ],
            [
                'nomor_jam' => 2,
                'jam_mulai' => '07:45:00',
                'jam_selesai' => '08:30:00',
                'is_aktif' => true,
            ],
            [
                'nomor_jam' => 3,
                'jam_mulai' => '08:30:00',
                'jam_selesai' => '09:15:00',
                'is_aktif' => true,
            ],
            [
                'nomor_jam' => 4,
                'jam_mulai' => '09:15:00',
                'jam_selesai' => '10:00:00',
                'is_aktif' => true,
            ],
            [
                'nomor_jam' => 5,
                'jam_mulai' => '10:15:00',
                'jam_selesai' => '11:00:00',
                'is_aktif' => true,
            ],
            [
                'nomor_jam' => 6,
                'jam_mulai' => '11:00:00',
                'jam_selesai' => '11:45:00',
                'is_aktif' => true,
            ],
            [
                'nomor_jam' => 7,
                'jam_mulai' => '11:45:00',
                'jam_selesai' => '12:30:00',
                'is_aktif' => true,
            ],
            [
                'nomor_jam' => 8,
                'jam_mulai' => '12:45:00',
                'jam_selesai' => '13:30:00',
                'is_aktif' => true,
            ],
            [
                'nomor_jam' => 9,
                'jam_mulai' => '13:30:00',
                'jam_selesai' => '14:15:00',
                'is_aktif' => true,
            ],
            [
                'nomor_jam' => 10,
                'jam_mulai' => '14:15:00',
                'jam_selesai' => '15:00:00',
                'is_aktif' => true,
            ],
            [
                'nomor_jam' => 11,
                'jam_mulai' => '15:00:00',
                'jam_selesai' => '15:45:00',
                'is_aktif' => true,
            ],
        ];

        foreach ($dataJamPelajaran as $item) {
            JamPelajaran::updateOrCreate(
                ['nomor_jam' => $item['nomor_jam']],
                [
                    'jam_mulai' => $item['jam_mulai'],
                    'jam_selesai' => $item['jam_selesai'],
                    'is_aktif' => $item['is_aktif'],
                ]
            );
        }
    }
}
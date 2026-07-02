<?php

namespace Database\Seeders;

use App\Models\TaarufPenilaianAspek;
use Illuminate\Database\Seeder;

class TaarufPenilaianAspekSeeder extends Seeder
{
    public function run(): void
    {
        $aspeks = [
            /*
            |--------------------------------------------------------------------------
            | HARI KE-1
            |--------------------------------------------------------------------------
            */
            [
                'hari' => 1,
                'kode' => 'materi_stadium_general',
                'nama_aspek' => 'Materi Stadium General',
                'tipe_penilaian' => 'individu',
                'urutan' => 1,
            ],
            [
                'hari' => 1,
                'kode' => 'pendalaman_materi_stadium_general',
                'nama_aspek' => 'Pendalaman Materi Stadium General',
                'tipe_penilaian' => 'individu',
                'urutan' => 2,
            ],
            [
                'hari' => 1,
                'kode' => 'resume_materi_stadium_general',
                'nama_aspek' => 'Resume Materi Stadium General',
                'tipe_penilaian' => 'individu',
                'urutan' => 3,
            ],
            [
                'hari' => 1,
                'kode' => 'materi_1',
                'nama_aspek' => 'Materi 1',
                'tipe_penilaian' => 'individu',
                'urutan' => 4,
            ],
            [
                'hari' => 1,
                'kode' => 'pendalaman_materi_1',
                'nama_aspek' => 'Pendalaman Materi 1',
                'tipe_penilaian' => 'individu',
                'urutan' => 5,
            ],
            [
                'hari' => 1,
                'kode' => 'resume_materi_1',
                'nama_aspek' => 'Resume Materi 1',
                'tipe_penilaian' => 'individu',
                'urutan' => 6,
            ],
            [
                'hari' => 1,
                'kode' => 'keaktifan_ruangan',
                'nama_aspek' => 'Keaktifan di Ruangan',
                'tipe_penilaian' => 'individu',
                'urutan' => 7,
            ],
            [
                'hari' => 1,
                'kode' => 'harian_kelompok',
                'nama_aspek' => 'Harian Kelompok',
                'tipe_penilaian' => 'kelompok',
                'urutan' => 8,
            ],
            [
                'hari' => 1,
                'kode' => 'kedisiplinan',
                'nama_aspek' => 'Kedisiplinan',
                'tipe_penilaian' => 'individu',
                'urutan' => 9,
            ],

            /*
            |--------------------------------------------------------------------------
            | HARI KE-2
            |--------------------------------------------------------------------------
            */
            [
                'hari' => 2,
                'kode' => 'materi_1',
                'nama_aspek' => 'Materi 1',
                'tipe_penilaian' => 'individu',
                'urutan' => 1,
            ],
            [
                'hari' => 2,
                'kode' => 'pendalaman_materi_1',
                'nama_aspek' => 'Pendalaman Materi 1',
                'tipe_penilaian' => 'individu',
                'urutan' => 2,
            ],
            [
                'hari' => 2,
                'kode' => 'resume_materi_1',
                'nama_aspek' => 'Resume Materi 1',
                'tipe_penilaian' => 'individu',
                'urutan' => 3,
            ],
            [
                'hari' => 2,
                'kode' => 'materi_2',
                'nama_aspek' => 'Materi 2',
                'tipe_penilaian' => 'individu',
                'urutan' => 4,
            ],
            [
                'hari' => 2,
                'kode' => 'pendalaman_materi_2',
                'nama_aspek' => 'Pendalaman Materi 2',
                'tipe_penilaian' => 'individu',
                'urutan' => 5,
            ],
            [
                'hari' => 2,
                'kode' => 'resume_materi_2',
                'nama_aspek' => 'Resume Materi 2',
                'tipe_penilaian' => 'individu',
                'urutan' => 6,
            ],
            [
                'hari' => 2,
                'kode' => 'keaktifan_ruangan',
                'nama_aspek' => 'Keaktifan di Ruangan',
                'tipe_penilaian' => 'individu',
                'urutan' => 7,
            ],
            [
                'hari' => 2,
                'kode' => 'harian_kelompok',
                'nama_aspek' => 'Harian Kelompok',
                'tipe_penilaian' => 'kelompok',
                'urutan' => 8,
            ],
            [
                'hari' => 2,
                'kode' => 'kedisiplinan',
                'nama_aspek' => 'Kedisiplinan',
                'tipe_penilaian' => 'individu',
                'urutan' => 9,
            ],

            /*
            |--------------------------------------------------------------------------
            | HARI KE-3
            |--------------------------------------------------------------------------
            */
            [
                'hari' => 3,
                'kode' => 'materi_3',
                'nama_aspek' => 'Materi 3',
                'tipe_penilaian' => 'individu',
                'urutan' => 1,
            ],
            [
                'hari' => 3,
                'kode' => 'pendalaman_materi_3',
                'nama_aspek' => 'Pendalaman Materi 3',
                'tipe_penilaian' => 'individu',
                'urutan' => 2,
            ],
            [
                'hari' => 3,
                'kode' => 'resume_materi_3',
                'nama_aspek' => 'Resume Materi 3',
                'tipe_penilaian' => 'individu',
                'urutan' => 3,
            ],
            [
                'hari' => 3,
                'kode' => 'materi_4',
                'nama_aspek' => 'Materi 4',
                'tipe_penilaian' => 'individu',
                'urutan' => 4,
            ],
            [
                'hari' => 3,
                'kode' => 'pendalaman_materi_4',
                'nama_aspek' => 'Pendalaman Materi 4',
                'tipe_penilaian' => 'individu',
                'urutan' => 5,
            ],
            [
                'hari' => 3,
                'kode' => 'resume_materi_4',
                'nama_aspek' => 'Resume Materi 4',
                'tipe_penilaian' => 'individu',
                'urutan' => 6,
            ],
            [
                'hari' => 3,
                'kode' => 'keaktifan_ruangan',
                'nama_aspek' => 'Keaktifan di Ruangan',
                'tipe_penilaian' => 'individu',
                'urutan' => 7,
            ],
            [
                'hari' => 3,
                'kode' => 'harian_kelompok',
                'nama_aspek' => 'Harian Kelompok',
                'tipe_penilaian' => 'kelompok',
                'urutan' => 8,
            ],
            [
                'hari' => 3,
                'kode' => 'kedisiplinan',
                'nama_aspek' => 'Kedisiplinan',
                'tipe_penilaian' => 'individu',
                'urutan' => 9,
            ],

            /*
            |--------------------------------------------------------------------------
            | HARI KE-4
            |--------------------------------------------------------------------------
            */
            [
                'hari' => 4,
                'kode' => 'materi_5',
                'nama_aspek' => 'Materi 5',
                'tipe_penilaian' => 'individu',
                'urutan' => 1,
            ],
            [
                'hari' => 4,
                'kode' => 'pendalaman_materi_5',
                'nama_aspek' => 'Pendalaman Materi 5',
                'tipe_penilaian' => 'individu',
                'urutan' => 2,
            ],
            [
                'hari' => 4,
                'kode' => 'resume_materi_5',
                'nama_aspek' => 'Resume Materi 5',
                'tipe_penilaian' => 'individu',
                'urutan' => 3,
            ],
            [
                'hari' => 4,
                'kode' => 'nilai_tambahan',
                'nama_aspek' => 'Nilai Tambahan',
                'tipe_penilaian' => 'individu',
                'urutan' => 4,
            ],
            [
                'hari' => 4,
                'kode' => 'general_review_kelompok',
                'nama_aspek' => 'General Review Per Kelompok',
                'tipe_penilaian' => 'kelompok',
                'urutan' => 5,
            ],
            [
                'hari' => 4,
                'kode' => 'keaktifan_ruangan',
                'nama_aspek' => 'Keaktifan di Ruangan',
                'tipe_penilaian' => 'individu',
                'urutan' => 6,
            ],
            [
                'hari' => 4,
                'kode' => 'harian_kelompok',
                'nama_aspek' => 'Harian Kelompok',
                'tipe_penilaian' => 'kelompok',
                'urutan' => 7,
            ],
            [
                'hari' => 4,
                'kode' => 'kedisiplinan',
                'nama_aspek' => 'Kedisiplinan',
                'tipe_penilaian' => 'individu',
                'urutan' => 8,
            ],
        ];

        foreach ($aspeks as $aspek) {
            TaarufPenilaianAspek::updateOrCreate(
                [
                    'hari' => $aspek['hari'],
                    'kode' => $aspek['kode'],
                ],
                [
                    'nama_aspek' => $aspek['nama_aspek'],
                    'tipe_penilaian' => $aspek['tipe_penilaian'],
                    'urutan' => $aspek['urutan'],
                    'is_active' => true,
                ]
            );
        }
    }
}

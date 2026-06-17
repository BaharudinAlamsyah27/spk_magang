<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat Akun Admin dan Mentor Lapangan
        DB::table('users')->insert([
            [
                'name' => 'Admin Dinkominfotik',
                'email' => 'admin@brebes.go.id',
                'password' => Hash::make('password123'),
                'role' => 'admin', // <-- Atribut role Admin
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mentor Lapangan',
                'email' => 'mentor@brebes.go.id',
                'password' => Hash::make('password123'),
                'role' => 'mentor', // <-- Atribut role Mentor
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 2. Buat Data Kriteria Awal (Untuk ROC)
        // Default: 1. Kedisiplinan, 2. Sikap, 3. Produktivitas
        $kriteria = [
            [
                'nama_kriteria' => 'Kedisiplinan (Absensi)',
                'jenis' => 'benefit',
                'prioritas' => 1,
                // Rumus ROC 3 Kriteria, Ranking 1: (1 + 1/2 + 1/3) / 3 = 0.6111
                'bobot' => 0.6111, 
                'created_at' => now(),
            ],
            [
                'nama_kriteria' => 'Sikap & Etika',
                'jenis' => 'benefit',
                'prioritas' => 2,
                // Rumus ROC 3 Kriteria, Ranking 2: (0 + 1/2 + 1/3) / 3 = 0.2777
                'bobot' => 0.2777,
                'created_at' => now(),
            ],
            [
                'nama_kriteria' => 'Produktivitas Kerja',
                'jenis' => 'benefit',
                'prioritas' => 3,
                // Rumus ROC 3 Kriteria, Ranking 3: (0 + 0 + 1/3) / 3 = 0.1111
                'bobot' => 0.1111,
                'created_at' => now(),
            ]
        ];
        DB::table('criterias')->insert($kriteria);

        // 3. Buat Data Peserta Dummy (Contoh)
        DB::table('interns')->insert([
            [
                'nama_lengkap' => 'Baharudin Alamsyah',
                'nis_nim' => '22670044',
                'asal_instansi' => 'UPGRIS',
                'jurusan' => 'Informatika',
                'no_hp' => '081234567890',
                'tanggal_masuk' => '2025-01-01',
                'tanggal_selesai' => '2025-04-01',
                'status' => 'Aktif',
                'created_at' => now(),
            ],
            [
                'nama_lengkap' => 'Siswa SMK Teladan',
                'nis_nim' => '123456',
                'asal_instansi' => 'SMK 1 Brebes',
                'jurusan' => 'TKJ',
                'no_hp' => '08987654321',
                'tanggal_masuk' => '2025-02-01',
                'tanggal_selesai' => '2025-05-01',
                'status' => 'Aktif',
                'created_at' => now(),
            ]
        ]);
    }
}
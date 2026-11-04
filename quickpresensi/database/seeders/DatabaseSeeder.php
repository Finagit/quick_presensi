<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\Kegiatan;
use App\Models\Presensi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 0. Akun Super Admin Khusus Pemilik
        $this->call(SuperAdminSeeder::class);

        // 1. Akun Admin & Peserta
        $admin = User::updateOrCreate(
            ['email' => 'admin@fasilkom.ac.id'],
            [
                'name' => 'Administrator Kemahasiswaan',
                'instansi' => 'Teknik Informatika UIM',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $panitia = User::updateOrCreate(
            ['email' => 'panitia@fasilkom.ac.id'],
            [
                'name' => 'Panitia BEM Fasilkom',
                'instansi' => 'BEM Fasilkom',
                'username' => 'panitia',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $peserta = User::updateOrCreate(
            ['email' => 'peserta@fasilkom.ac.id'],
            [
                'name' => 'Aditya Maulana Pratama',
                'instansi' => 'Teknik Informatika UIM',
                'username' => '2110511042',
                'password' => Hash::make('peserta123'),
                'role' => 'peserta',
            ]
        );

        // 2. Data Induk Mahasiswa
        $mahasiswas = [
            [
                'nim' => '2110511042',
                'nama_lengkap' => 'Aditya Maulana Pratama',
                'program_studi' => 'Teknik Informatika',
                'angkatan' => 2021,
                'email' => 'aditya@mahasiswa.ac.id',
                'no_hp' => '081234567891',
            ],
            [
                'nim' => '2110511018',
                'nama_lengkap' => 'Ahmad Fauzi',
                'program_studi' => 'Sistem Informasi',
                'angkatan' => 2021,
                'email' => 'ahmad.fauzi@mahasiswa.ac.id',
                'no_hp' => '081234567892',
            ],
            [
                'nim' => '2210512033',
                'nama_lengkap' => 'Siti Nurhaliza',
                'program_studi' => 'Teknik Informatika',
                'angkatan' => 2022,
                'email' => 'siti.nurhaliza@mahasiswa.ac.id',
                'no_hp' => '081234567893',
            ],
            [
                'nim' => '2010511044',
                'nama_lengkap' => 'Kevin Sanjaya',
                'program_studi' => 'Ilmu Komputer',
                'angkatan' => 2020,
                'email' => 'kevin.sanjaya@mahasiswa.ac.id',
                'no_hp' => '081234567894',
            ],
            [
                'nim' => '2310514012',
                'nama_lengkap' => 'Nabila Putri',
                'program_studi' => 'Sains Data',
                'angkatan' => 2023,
                'email' => 'nabila.putri@mahasiswa.ac.id',
                'no_hp' => '081234567895',
            ],
            [
                'nim' => '2110511089',
                'nama_lengkap' => 'Budi Prasetyo',
                'program_studi' => 'Sistem Informasi',
                'angkatan' => 2021,
                'email' => 'budi.prasetyo@mahasiswa.ac.id',
                'no_hp' => '081234567896',
            ],
        ];

        foreach ($mahasiswas as $mhs) {
            Mahasiswa::updateOrCreate(['nim' => $mhs['nim']], $mhs);
        }

        // 3. Kegiatan Acara Utama Sesuai Mockup UI
        $kegiatan = Kegiatan::updateOrCreate(
            ['qr_token' => 'SEC-98A2F1'],
            [
                'nama_kegiatan' => 'Seminar Nasional AI & Karir Teknologi 2025',
                'deskripsi' => 'Seminar seputar perkembangan kecerdasan buatan dan prospek karir di era digital.',
                'kategori' => 'Seminar/Workshop',
                'tanggal_kegiatan' => Carbon::today(),
                'waktu_mulai' => '09:00:00',
                'waktu_selesai' => '12:00:00',
                'lokasi_nama' => 'Auditorium Gedung Rektorat Lt. 3 • BEM Fasilkom',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'radius_meter' => 100,
                'kuota_peserta' => 200,
                'totp_secret' => 'JBSWY3DPEHPK3PXP',
                'is_dinamis' => true,
                'id_panitia' => $panitia->id,
                'status_kegiatan' => 'aktif',
            ]
        );

        // 4. Sample Record Presensi Sesuai UI Mockup
        $presensiData = [
            [
                'id_kegiatan' => $kegiatan->id_kegiatan,
                'nim' => '2110511018', // Ahmad Fauzi
                'waktu_hadir' => Carbon::today()->setTime(8, 52, 10),
                'status' => 'hadir',
                'jarak_meter' => 12.5,
            ],
            [
                'id_kegiatan' => $kegiatan->id_kegiatan,
                'nim' => '2210512033', // Siti Nurhaliza
                'waktu_hadir' => Carbon::today()->setTime(9, 5, 22),
                'status' => 'hadir',
                'jarak_meter' => 25.0,
            ],
            [
                'id_kegiatan' => $kegiatan->id_kegiatan,
                'nim' => '2010511044', // Kevin Sanjaya
                'waktu_hadir' => Carbon::today()->setTime(9, 25, 40),
                'status' => 'terlambat',
                'jarak_meter' => 45.2,
            ],
            [
                'id_kegiatan' => $kegiatan->id_kegiatan,
                'nim' => '2310514012', // Nabila Putri
                'waktu_hadir' => Carbon::today()->setTime(9, 31, 15),
                'status' => 'terlambat',
                'jarak_meter' => 60.8,
            ],
            [
                'id_kegiatan' => $kegiatan->id_kegiatan,
                'nim' => '2110511042', // Aditya Maulana Pratama
                'waktu_hadir' => Carbon::today()->setTime(9, 14, 22),
                'status' => 'hadir',
                'jarak_meter' => 8.4,
            ],
        ];

        foreach ($presensiData as $p) {
            Presensi::updateOrCreate(
                ['id_kegiatan' => $p['id_kegiatan'], 'nim' => $p['nim']],
                $p
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    /**
     * Seed akun Super Admin tunggal khusus pemilik KuickPresensi.
     */
    public function run(): void
    {
        // Email pemilik akun Super Admin (Fina Laylali)
        $superAdminEmail = env('SUPERADMIN_EMAIL', 'ceomuda@gmail.com');

        // 1. Pastikan seluruh akun lain TIDAK memiliki role superadmin (Strictly Single Super Admin)
        User::where('role', 'superadmin')
            ->where('email', '!=', $superAdminEmail)
            ->update(['role' => 'admin']);

        // 2. Cari akun pemilik yang sudah ada atau buat baru jika belum terdaftar
        $user = User::where('email', $superAdminEmail)->first();

        if ($user) {
            // Perbarui role menjadi superadmin tanpa mengubah atau menampilkan password
            $user->role = 'superadmin';
            $user->instansi = 'Owner & Pemilik KuickPresensi';
            $user->is_active = true;
            $user->save();

            UserActivity::create([
                'user_id' => $user->id,
                'activity_type' => 'role_elevated',
                'description' => 'Hak akses akun ditingkatkan menjadi Super Admin (Pemilik Sistem)',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System/Backend Seeder',
            ]);

            $this->command->info("Akun Super Admin untuk [{$user->email}] berhasil dikonfigurasi.");
        } else {
            // Buat akun baru jika belum ada
            $plainPassword = env('SUPERADMIN_PASSWORD') ?: Str::random(16);

            $user = User::create([
                'name' => env('SUPERADMIN_NAME', 'Dani (Pemilik KuickPresensi)'),
                'email' => $superAdminEmail,
                'password' => Hash::make($plainPassword),
                'role' => 'superadmin',
                'instansi' => 'Owner & Pemilik KuickPresensi',
                'is_active' => true,
                'last_active_at' => now(),
            ]);

            UserActivity::create([
                'user_id' => $user->id,
                'activity_type' => 'superadmin_created',
                'description' => 'Akun Super Admin resmi dibuat melalui Seeder Backend',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System/Backend Seeder',
            ]);

            $this->command->info("Akun Super Admin baru berhasil dibuat untuk [{$user->email}].");
        }
    }
}


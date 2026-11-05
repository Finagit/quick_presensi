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
        // Email pemilik akun Super Admin (Fina Layali)
        $superAdminEmail = env('SUPERADMIN_EMAIL', 'ceomuda@gmail.com');
        $superAdminName = env('SUPERADMIN_NAME', 'Fina Layali');
        $superAdminPassword = env('SUPERADMIN_PASSWORD', 'admin123');

        // 1. Pastikan seluruh akun lain TIDAK memiliki role superadmin (Strictly Single Super Admin)
        User::where('role', 'superadmin')
            ->where('email', '!=', $superAdminEmail)
            ->update(['role' => 'admin']);

        // 2. Cari akun pemilik yang sudah ada atau buat baru jika belum terdaftar
        $user = User::where('email', $superAdminEmail)->first();

        if ($user) {
            // Perbarui identitas, status, dan password akun Super Admin
            $user->name = $superAdminName;
            $user->role = 'superadmin';
            $user->instansi = 'Owner & Pemilik KuickPresensi';
            $user->is_active = true;
            $user->password = Hash::make($superAdminPassword);
            $user->save();

            UserActivity::create([
                'user_id' => $user->id,
                'activity_type' => 'superadmin_restored',
                'description' => 'Akses akun Super Admin (Pemilik Sistem) berhasil dipulihkan',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System/Backend Seeder',
            ]);

            $this->command->info("Akses akun Super Admin untuk [{$user->email}] berhasil dipulihkan.");
        } else {
            // Buat akun baru jika belum ada
            $user = User::create([
                'name' => $superAdminName,
                'email' => $superAdminEmail,
                'password' => Hash::make($superAdminPassword),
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


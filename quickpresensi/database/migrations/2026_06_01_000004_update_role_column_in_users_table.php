<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan nilai panitia diubah menjadi admin sebelum enum diganti
        DB::table('users')->where('role', 'panitia')->update(['role' => 'admin']);

        // Ubah skema kolom role menjadi enum('admin', 'peserta')
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'peserta') NOT NULL DEFAULT 'peserta'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'panitia') NOT NULL DEFAULT 'panitia'");
    }
};


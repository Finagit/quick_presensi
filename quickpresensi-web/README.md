# QuickPresensi Web (JavaScript + Supabase)

Proyek ini merupakan hasil migrasi penuh aplikasi **QuickPresensi** dari arsitektur backend **Laravel 11 + MySQL** menjadi aplikasi frontend modern berbasis **HTML5, Tailwind CSS, JavaScript (ES6+), dan Supabase (PostgreSQL, Row Level Security, Auth, Realtime)**.

> [!NOTE]
> Proyek Laravel asli yang berada di folder `d:\Resensi Qr qode\quickpresensi` **TETAP UTUH 100%** dan tidak dihapus maupun dimodifikasi. Proyek `quickpresensi-web` ini berdiri secara mandiri di foldernya sendiri.

---

## 🎨 Tampilan & Fitur yang Dipertahankan 100%
- **Desain & Tema**: Dark mode eksklusif (`#0a0f1c` / `#040817`), aksen cyan (`#22d3ee`), font Plus Jakarta Sans, dan ikon Lucide.
- **Sidebar & Navigasi**: Sidebar fixed di sebelah kiri dengan profil Admin di posisi bawah (`mt-auto`), responsif mobile drawer, dan navigasi menu lengkap.
- **Autentikasi**: Login Peserta & Admin (dengan switch tab), Register akun, Dropdown Profil Pengguna, dan portal kendali Super Admin (`ceomuda@gmail.com` - Fina Layali).
- **Manajemen Kegiatan**: Input tanggal format Indonesia (`DD-MM-YYYY`) menggunakan Flatpickr bahasa Indonesia, kunci koordinat GPS lokasi kegiatan, kuota peserta, dan token QR.
- **Layar QR Proyektor**: Auto-rotate token QR dinamis setiap 10 detik, kontrol jeda dan kunci sesi presensi, serta ticker kehadiran real-time.
- **Scanner Presensi**: Pemindai kamera barcode HTML5-QRCode, validasi radius Geofencing GPS (50 meter), formulir presensi manual NIM, dan perbaikan animasi background wave di lapisan paling belakang (`z-index: -1`) sehingga tombol dan form dapat diklik dengan sempurna.
- **Rekapitulasi**: Filter status kehadiran, metrik tingkat okupansi, dan ekspor data ke file CSV / Excel.
- **Monitoring Pengguna**: Manajemen hak akses (Admin/Peserta) dan status akun (Aktif/Nonaktif).
- **Tautan Media Sosial Resmi**: Instagram, YouTube, dan TikTok resmi QuickPresensi di footer login dan dashboard.

---

## 🚀 Cara Menjalankan Aplikasi Secara Lokal

Anda dapat menjalankan aplikasi ini di komputer lokal dengan mudah melalui salah satu opsi server HTTP berikut:

### Opsi 1: Menggunakan Python (Direkomendasikan)
Buka terminal (PowerShell atau Command Prompt) di folder `quickpresensi-web`, lalu jalankan:
```bash
python -m http.server 8080
```
Buka browser dan akses: **`http://localhost:8080`**

### Opsi 2: Menggunakan PHP CLI
```bash
php -S 127.0.0.1:8080
```
Buka browser dan akses: **`http://localhost:8080`**

### Opsi 3: Menggunakan VS Code Live Server
1. Buka folder `quickpresensi-web` di VS Code / Cursor / IDE pilihan Anda.
2. Klik kanan pada file `index.html` atau `login.html`.
3. Pilih **"Open with Live Server"**.

---

## 🧪 Akun Uji Coba Cepat (Mode Mock Database Lokal)

Aplikasi telah dilengkapi dengan **Smart Mock Fallback Database** di dalam `js/supabase-client.js`. Tanpa perlu setup database Supabase di awal, Anda sudah bisa langsung login dan mencoba seluruh fitur:

1. **Super Admin**:
   - Email: `ceomuda@gmail.com`
   - Password: Bebas (contoh: `123456`)
   - Hak Akses: Dashboard, Manajemen Kegiatan, Rekap, Monitoring Pengguna, & Portal Super Admin.

2. **Admin Panitia**:
   - Email: `admin@fasilkom.ac.id`
   - Password: Bebas (contoh: `123456`)
   - Hak Akses: Dashboard Admin, Manajemen Kegiatan, Layar QR Proyektor, Rekap Kehadiran.

3. **Peserta (Mahasiswa)**:
   - Email / NIM: `peserta@fasilkom.ac.id` atau NIM `2110511042`
   - Password: Bebas (contoh: `123456`)
   - Hak Akses: Langsung diarahkan ke halaman Scanner Presensi (`scanner.html`).

---

## ⚡ Status Integrasi Supabase Cloud

Aplikasi QuickPresensi Web telah **terhubung langsung ke project Supabase Cloud**:
- **Project URL**: `https://byrhyqfvuwinwydhyywq.supabase.co`
- **Publishable Key**: `sb_publishable_wbbU1wpHX-uObUr-j6XeZA_9KZfOOTq`
- **Mode Aplikasi**: **Supabase Cloud Aktif** (bukan lagi Mode Simulasi)

### Langkah Menjalankan Skema Database (Sekali Saja di Supabase Dashboard):
1. Buka [Supabase Dashboard](https://supabase.com/dashboard/project/byrhyqfvuwinwydhyywq).
2. Pilih menu **SQL Editor** pada navigasi sisi kiri.
3. Buka file [`supabase_schema.sql`](supabase_schema.sql), salin seluruh kodenya, tempelkan di SQL Editor, lalu klik tombol **Run**.
4. Seluruh tabel (`profiles`, `kegiatan`, `mahasiswa`, `presensi`), trigger otomatis akun pengguna, aturan Row Level Security (RLS) multi-tenancy, dan publication Supabase Realtime akan langsung aktif!

---

## 🛡️ Status Proyek & Keamanan
- **Keamanan Frontend**: Hanya menggunakan **Publishable Key** pada client browser. Secret Key / service_role key TIDAK pernah disimpan maupun diekspos di frontend.
- **Data Isolation (Multi-Tenancy)**: Menggunakan Supabase Row Level Security (RLS) sehingga setiap Admin hanya memiliki akses untuk melihat dan mengelola data kegiatan miliknya sendiri.
- **Kondisi Deployment**: Sesuai komitmen awal, aplikasi **belum dipublikasikan ke Netlify** sampai pengujian lokal oleh Anda selesai dan disetujui.


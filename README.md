# QuickPresensi - Smart QR Code & Geolocation Attendance System

QuickPresensi adalah sistem pencatatan kehadiran modern berbasis web yang mengombinasikan pemindaian **Dynamic Smart QR Code** dan **GPS Geolocation Tracking** untuk memastikan kehadiran peserta secara akurat, cepat, dan anti-curang.

---

## 🚀 Fitur Unggulan

- **Dynamic Smart QR Code**: Kode QR dinamis dengan token unik yang otomatis diperbarui secara berkala di layar proyektor untuk mencegah kecurangan foto/screenshot.
- **Geofencing & GPS Validation**: Verifikasi radius kehadiran peserta secara presisi menggunakan HTML5 Geolocation API.
- **Dashboard & Manajemen Kegiatan**: Pembuatan dan pengelolaan kegiatan, kuota peserta, toleransi waktu kehadiran, dan batas radius GPS per acara.
- **Isolasi Rekap & Export Data**: Rekap absensi terisolasi per kegiatan, lengkap dengan status kehadiran (*Tepat Waktu / Terlambat*), waktu presensi, jarak GPS, dan fitur ekspor data.
- **Scanner Terintegrasi**: Pemindai kamera responsif dilengkapi tombol toggle Flash (Senter) dan deteksi GPS otomatis di latar belakang.
- **Multi-Role Authentication**: Mendukung peran **Admin/Panitia** dan **Peserta/Siswa** dengan dashboard terpisah.

---

## 🛠️ Tech Stack

- **Backend Framework**: [Laravel 11 / 12](https://laravel.com) (PHP 8.2+)
- **Database**: SQLite / MySQL
- **Frontend & Styling**: Tailwind CSS, Blade Templates, Plus Jakarta Sans
- **QR Code Engine**: HTML5-QRCode, SimpleSoftwareIO QrCode
- **Sensors**: HTML5 Geolocation API, MediaStream Camera & Torch Constraints

---

## 📦 Panduan Instalasi Lokal

1. **Clone Repositori**:
   ```bash
   git clone https://github.com/Finagit/quick_presensi.git
   cd quick_presensi/quickpresensi
   ```

2. **Install Dependensi Composer & Node**:
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Migrasi & Seeding Database**:
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan Aplikasi**:
   ```bash
   php artisan serve
   ```
   Buka browser di `http://127.0.0.1:8000`.

---

## 📄 Lisensi
Hak Cipta &copy; 2026 QuickPresensi. Dikembangkan untuk efisiensi presensi digital kegiatan & institusi.


# Ringkasan Final Penelitian QuickPresensi (Dasar Penulisan Artikel Jurnal JuTISI)

Dokumen ini merupakan sintesis akhir dari seluruh basis kode aplikasi (`quickpresensi-web` dan `quickpresensi`), hasil inventarisasi 21 dokumen PDF unik ([Inventarisasi_Referensi.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Inventarisasi_Referensi.md)), analisis literatur ([Analisis_Literatur_QuickPresensi.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Analisis_Literatur_QuickPresensi.md)), catatan uji performa historis ([Laporan_Uji_Performa.md](file:///C:/Users/dsp/.gemini/antigravity/brain/1fab24da-848c-497c-8428-890c9818063d/Laporan_Uji_Performa.md)), serta hasil pengujian ulang terbaru ([Checklist_Pengujian_Ulang_QuickPresensi.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Checklist_Pengujian_Ulang_QuickPresensi.md)) dan aturan penulisan [Ringkasan_Studi_Artikel_JUTISI.md](file:///C:/Users/dsp/.gemini/antigravity/brain/1fab24da-848c-497c-8428-890c9818063d/Ringkasan_Studi_Artikel_JUTISI.md). Seluruh klaim dalam dokumen ini dibatasi pada bukti yang benar-benar teramati dalam kode sumber, dokumen referensi, dan catatan pengujian.

---

## 1. Tujuan Penelitian

Penelitian ini bertujuan merancang, membangun, dan mengevaluasi **QuickPresensi**, sebuah sistem informasi presensi digital berbasis web yang responsif dan ringan (tanpa kewajiban instalasi aplikasi seluler khusus bagi peserta) dengan integrasi **QR Code dinamis** (rotasi otomatis tiap **10 detik**) serta **algoritma Haversine** (*geofencing* radius `50 meter`), guna mempercepat pencatatan kehadiran, meminimalkan kesalahan rekapitulasi manual, dan mendukung kebutuhan operasional dua konteks acara (*Acara Umum/Seminar* serta *Absensi Sekolah*) pada lingkungan terpadu berbasis *cloud*.

---

## 2. Arsitektur Sistem & Fitur Aktual QuickPresensi

Berdasarkan pemeriksaan kode sumber di workspace, proyek QuickPresensi memiliki dua implementasi yang saling terkait:
1. **`quickpresensi-web` (Implementasi Web Statis & Supabase Cloud BaaS):** Berisi `12` halaman antarmuka HTML utama bergaya *Campus Portal* minimalis (putih, abu-abu slate, aksen biru tua `#1e3a8a`), terhubung ke backend *cloud* **Supabase** (`https://byrhyqfvuwinwydhyywq.supabase.co`) untuk autentikasi, basis data PostgreSQL, kebijakan *Row-Level Security* (RLS), dan sinkronisasi *real-time* (*Postgres Changes*), serta di-*deploy* pada CDN Netlify (`https://presensicepatkilat.netlify.app`). *(Catatan audit aset: terdapat duplikasi berkas JS identik pada root dan folder `js/`, serta perbedaan ukuran berkas root `data-siswa.js` vs `js/data-siswa.js`).*
2. **`quickpresensi` (Implementasi Backend Laravel v13.17 / PHP 8.3.30):** Memiliki `29` route terdaftar dengan arsitektur MVC (*Models*: `Kegiatan`, `Mahasiswa`, `Presensi`, `User`, `UserActivity`; *Controllers*: `AuthController`, `KegiatanController`, `PresensiController`, `UserMonitoringController`, `SuperAdminController`; tampilan Blade; serta migrasi basis data SQL).

### Daftar Fitur Utama yang Terimplementasi

| Modul / Halaman (`quickpresensi-web`) | Fungsi Teramati dalam Kode |
| :--- | :--- |
| **Autentikasi & Peran** (`index.html`, `login.html`, `register.html`, `js/auth.js`) | Login dan registrasi akun (`admin`, `super_admin`/`superadmin`, `peserta`) melalui Supabase Auth + sinkronisasi tabel `profiles`, validasi format & pesan error di `#loginAlertBox`, toggle lihat/sembunyikan kata sandi, dan logout ke `login.html?logout=1`. |
| **Dashboard Analitik** (`dashboard.html`, `js/dashboard.js`) | Panel ringkasan admin & super admin berisi 4 kartu metrik utama, **5 grafik Chart.js**, serta tabel komparasi kegiatan. |
| **Manajemen Kegiatan Multi-Mode** (`kegiatan.html`, `js/kegiatan.js`) | CRUD sesi kegiatan dengan 2 tipe presensi: (1) **`Terbuka` (Acara Umum/Seminar)** dilengkapi pilihan `Kategori Jenjang` (`Kuliah`, `SMK/MA`, `MTs`, `Guru`); (2) **`Tertutup` (Absensi Sekolah)** dilengkapi penetapan `target_kelas` (mis. `VII`, `VIII`, `IX`, `XII RPL 1`), pencarian, tab filter (*Semua*, *Absensi Sekolah*, *Acara Umum*), dan pemilih tanggal Flatpickr bahasa Indonesia. |
| **Master Data Siswa** (`data-siswa.html`, `js/data-siswa.js`) | Pengelolaan data siswa (`master_peserta`) untuk akun `admin` serta mode baca-saja (*Read-Only* + banner *Mode Pemantauan Super Admin*) untuk akun `super_admin`. |
| **Layar Proyektor QR Dinamis** (`layar-qr.html`; padanan Laravel: `layar-qr.blade.php`) | Menampilkan QR Code beresolusi jelas untuk dipindai peserta, rotasi token `SEC-XXXXXX` otomatis tiap **10 detik**, bilah hitung mundur, kontrol **Jeda/Lanjut QR**, **Kunci Sesi**, mode *Fullscreen*, pengaturan **IP Host Wi-Fi** (`QP_HOST_OVERRIDE`), serta *Live Feed* presensi *real-time*. |
| **Presensi Publik Dinamis & Scanner** (`absen.html`, `js/absen.js`, `scanner.html`, `js/presensi.js`) | `absen.html` menyediakan form publik tanpa login: pada *Acara Umum* field input menyesuaikan jenjang (`Kuliah`: Nama, Fakultas, Prodi, NIM; `SMK/MA`: Nama, Jurusan, Kelas, No Absen; `MTs`: Nama, Kelas, No Absen; `Guru`: Nama, NIP); pada *Absensi Sekolah* dropdown hanya menampilkan siswa dengan kelas sesuai `target_kelas` dan menonaktifkan siswa yang sudah tercatat hadir. `scanner.html` menyediakan pemindai kamera `Html5Qrcode` + form input manual NIM. |
| **Laporan Rekapitulasi & Ekspor CSV** (`rekap.html`, `js/rekap.js`, `js/presensi.js`) | Memisahkan tampilan mode **Sekolah** (ubah status manual `Hadir`, `Sakit`, `Izin`, `Alpa` per siswa) dan mode **Seminar/Acara Umum** (filter `Tepat Waktu` vs `Terlambat` dengan toleransi 15 menit dari `waktu_mulai`), serta ekspor data ke format `.csv` (*UTF-8 BOM*, kompatibel Excel). |
| **Monitoring & Isolasi Multi-Tenancy** (`monitoring-pengguna.html`, `superadmin.html`, `supabase_schema.sql`) | Isolasi kepemilikan data berbasis `id_panitia` / `user_id` untuk admin reguler, sedangkan `super_admin` dapat memantau seluruh kegiatan, daftar pengguna, aktivasi akun, dan mutasi peran. |

---

## 3. Metode Pengembangan (Agile Scrum)

Untuk penulisan naskah ilmiah (Bab II JuTISI), proses iterasi pengembangan QuickPresensi selaras dengan pendekatan **Agile Scrum** (atau **Hybrid Waterfall–Scrum** bila rancangan skema basis data awal ditempatkan sebagai fase analisis/perancangan awal sebelum iterasi sprint), sebagaimana dirujuk pada klaster metodologi literatur (`refrensi 15–22`, serta pendukung arsitektur/evaluasi `refrensi 23–24`):

1. **Rujukan Pola Scrum dari Literatur:**
   - Pola implementasi Scrum aplikasi web menggunakan **3–4 Sprint berdurasi pendek (1–2 minggu atau 12–18 hari per sprint)** dengan pemecahan kebutuhan ke dalam *Product Backlog* / *User Stories*, estimasi *story points* (*Planning Poker*), *Daily Scrum*, *Sprint Review*, dan *Sprint Retrospective* (`refrensi 19, 20, 21, 22`).
   - Integrasi perancangan awal terstruktur (*Analysis & Database Schema Design*) dilanjutkan dengan iterasi pengembangan fitur mingguan (*Sprint*) mengacu langsung pada pola **Hybrid Waterfall–Scrum** di `refrensi 22.pdf` (*Jurnal RESTI*, 2024).
2. **Jejak Iterasi Nyata pada Pengembangan QuickPresensi (Terobservasi):**
   - Evolusi kode dan riwayat permintaan pengembangan memperlihatkan siklus penyempurnaan bertahap (inkremental): (a) pembangunan fondasi basis data multi-tenant (`supabase_schema.sql` / migrasi Laravel) dan mekanisme QR Dinamis + Haversine; (b) penambahan mode *Acara Umum* dinamis 4 jenjang serta filter otomatis `target_kelas` pada *Absensi Sekolah*; (c) perbaikan bug pemisahan mode rekap seminar vs sekolah dan perbaikan autentikasi; serta (d) perancangan ulang antarmuka seluruh 12 halaman menuju desain *Campus Portal* minimalis dan pengujian ulang responsivitas.
   - **Catatan Kejujuran Penulisan Metode:** Karena artefak manajemen sprint formal (seperti daftar numerik *story points Planning Poker*, papan *burn-down chart*, atau catatan harian *Daily Scrum* ber-tanggal) tidak tersimpan sebagai log proyek di repositori, penulis **tidak boleh mengarang angka *story points* atau tanggal fiktif** pada artikel; cukup uraikan pembagian modul/tahap iterasi yang benar-benar dikerjakan sesuai fitur aktual sistem, atau lengkapi dokumentasi *backlog* fitur berdasarkan riwayat nyata pengembangan.

---

## 4. Implementasi QR Code Dinamis & Algoritma Haversine

### 4.1 QR Code Dinamis (Rotasi Otomatis 10 Detik)
- **Status Terkini:** Dikonfirmasi oleh pengguna bahwa **QR Code dinamis masih berfungsi dan berubah otomatis setiap 10 detik**.
- **Mekanisme pada Kode Sumber:**
  - Baik `quickpresensi-web/layar-qr.html` (baris 229, 350–362) maupun `quickpresensi/resources/views/layar-qr.blade.php` (baris 385–424) menginisialisasi penghitung mundur `secondsLeft = 10` detik. Setiap kali hitungan mencapai `0`, sistem membangkitkan token acak berformat `'SEC-' + Math.random().toString(36).substring(2, 8).toUpperCase()`, memperbarui tampilan QR Code melalui `QRCode.makeCode(...)`, dan mengatur ulang bilah progres (*countdownBar*).
  - Panitia memiliki kontrol langsung untuk menahan perputaran (**Jeda QR / Lanjut QR**) atau menutup sesi permanen (**Kunci Sesi**).
  - **Perbedaan Teknis antara Kedua Basis Kode:** Pada versi Laravel (`layar-qr.blade.php` baris 380), teks di dalam QR berpola `kegiatan_id=${kegiatanId}&token=${token}`; sedangkan pada `quickpresensi-web/layar-qr.html` (baris 285 & 335), URL di dalam QR berpola `absen.html?id=${idKegiatan}` tanpa menyisipkan token acak tersebut ke parameter query URL, dan pada kedua versi belum ditemukan mekanisme server-side *nonce store* / penandatanganan *HMAC* untuk menolak token kedaluwarsa yang melewati batas 10 detik secara ketat.

### 4.2 Algoritma Haversine (*Geofencing* Radius 50 Meter)
- **Rumus Matematis yang Digunakan:**
  Both basis kode mengimplementasikan rumus jarak lingkaran besar **Haversine** dengan jari-jari rata-rata Bumi $R = 6.371.000\text{ meter}$ dan batas radius **$50\text{ meter}$**:
  $$a = \sin^2\left(\frac{\Delta\phi}{2}\right) + \cos(\phi_1)\cos(\phi_2)\sin^2\left(\frac{\Delta\lambda}{2}\right), \qquad c = 2\,\text{atan2}\left(\sqrt{a},\sqrt{1-a}\right), \qquad d = R \cdot c$$
  - Pada `quickpresensi/app/Http/Controllers/PresensiController.php` (baris 130–164, 373–385): `calculateHaversine($kampusLat, $kampusLon, $userLat, $userLon)` dijalankan aktif di server menggunakan acuan pusat kampus tetap `(-7.1706, 113.4735)` dan `$maxRadius = 50`. Bila `$jarakMeter > 50` (untuk non-admin) atau koordinat GPS kosong pada peserta non-admin, server menolak pengajuan presensi (*'Presensi Ditolak! Anda berada di luar radius kampus'*).
  - Pada `quickpresensi-web/js/geo.js` (`GeoModule.calculateHaversine`, baris 8–18) dan `js/config.js` (`KAMPUS_LAT: -7.1706`, `KAMPUS_LON: 113.4735`, `MAX_RADIUS_METER: 50`): rumus matematis identik tetap tersedia, namun pada skrip pemanggilan terkini (`js/geo.js` baris 21, `absen.js`, `js/presensi.js` baris 86–87) pengambilan GPS dari browser berada dalam mode nonaktif (`null` / `jarakMeter = 0`), dan baris 109–110 `js/presensi.js` masih mengandung variabel `targetLat`/`targetLon` yang tidak didefinisikan dalam fungsi `submitPresensi`.
- **Kendala Validasi Lokasi yang Teramati:**
  Penguji/pengguna mengonfirmasi bahwa **Haversine masih digunakan, tetapi terkadang mengalami kendala validasi lokasi** (seperti penolakan/terblokirnya pemindaian meskipun peserta berada dekat dengan laptop/panitia). Hal ini sejalan dengan penyebab teknis pada kode (patokan koordinat kampus tetap `-7.1706, 113.4735` serta radius ketat 50 m) dan bukti literatur (`refrensi 6.pdf` tentang *GPS drift* di gedung beton bertulang dan `refrensi 9.pdf` tentang tingginya *False Rejection Rate* akibat ketidakpastian akurasi GPS browser).

---

## 5. Landasan Literatur dari 21 Referensi

Seluruh 21 berkas PDF di `penyusunan artikel/Refrensi/` terverifikasi **100% terbaca dan 0 duplikat** (`18` artikel jurnal ilmiah, `1` prosiding konferensi, `2` laporan proyek sarjana; terbitan **2020–2026** sehingga seluruhnya memenuhi syarat kemutakhiran 10 tahun terakhir pada JuTISI yang mensyaratkan minimal 15 pustaka):

1. **QR Code Dinamis (`6` artikel inti + `4` pembanding statis):**
   - `refrensi 5.pdf` (Nwabuwe dkk., 2023): Base64 QR berotasi **20 detik** + *Ray Casting* poligon + IMEI.
   - `refrensi 6.pdf` (Gaftandzhieva & Lyavova, 2026): Dynamic `UUIDv4` (*indirect encoding*) + anti-duplikat + `SSAID/IDFV` + **Haversine 50 m** (pangkas waktu absensi 22 siswa dari 3,5 menit menjadi **25 detik** / **-88%**).
   - `refrensi 8.pdf` (Mohammed & Zidan, 2023): *Animated QR* 6 hash MD5 tiap **500 ms** + geolokasi (skor rata-rata 3 pakar **3,67/5**).
   - `refrensi 9.pdf` (Amoanu dkk., 2026): *Rotating QR* bertanda tangan **HMAC–SHA-1** (default **45 detik**, *nonce* 96-bit) + **Haversine sadar-ketidakpastian** (simulasi **75.000** & **6,75 juta** keputusan; *lock error* SQLite **32,12%** pada 250 koneksi).
   - `refrensi 12.pdf` (Chanthinok dkk., 2026): Web SaaS cloud PHP/MySQL + QR berbatas waktu + foto langsung (`N = 27.070`; **92,84%** setuju meningkatkan efisiensi; kepuasan **4,30/5**).
   - `refrensi 13.pdf` (Keau dkk., 2021): QR refresh **60 detik** + NFC + Beacon (menyoroti hambatan login awal & kepemilikan smartphone pada *native app*).
   - Pembanding QR statis: `refrensi 1.pdf` (Kumar dkk., 2025), `refrensi 2.pdf` (Ikogwe Assurance, 2023 — **SUS 71,5** pada `n=10`), `Refrensi 3.pdf` (Ibrahim & Talfan, 2021 — Flutter + Firebase pada `>30` Android), dan `refrensi 14.pdf` (Rivera dkk., 2023 — QR + *face recognition*, **ISO 25010 mean 4,72** pada `n=28`). *(Serta `refrensi 4.pdf` [Akinola dkk., 2021] sebagai pembanding biometrik sidik jari Arduino yang memangkas waktu dari 15,4 dtk menjadi 3,1 dtk pada `n=50`).*
2. **Algoritma Haversine (`2` artikel eksplisit + `2` pembanding):** `refrensi 6.pdf` (radius **50 m**, mengungkap *GPS drift* di gedung beton bertulang) dan `refrensi 9.pdf` (membuktikan FRR naik ke **20,30%–84,80%** saat ketidakpastian akurasi GPS diperhitungkan, serta *compound attack* koordinat palsu browser lolos **200/200**); dibandingkan `refrensi 5.pdf` (*Ray Casting*) dan `refrensi 8.pdf` (geolokasi tanpa rumus).
3. **Agile Scrum & Rekayasa Perangkat Lunak (`8` artikel Scrum + `2` pendukung Agile/evaluasi):** `refrensi 15.pdf` (AGRM risiko dalam Scrum, 20 vs 3 risiko teridentifikasi), `refrensi 16.pdf` (*Agile-Concurrent hybrid* konseptual), `refrensi 17.pdf` (Scrum 3 minggu tim terdistribusi + OutSystems, skor Scrum **4,53/5**), `refrensi 18.pdf` (Scrum paralel 1 minggu, metrik repositori), `Refrensi 19.pdf` (4 Sprint / 38 hari mobile), `refrensi 20.pdf` (5 fase Scrum + MVC + **Cronbach's alpha 0,855**, `n=40`), `refrensi21.pdf` (Planning Poker 33 *story points* + validasi **8 ahli**, mean **2,76/3**), `refrensi 22.pdf` (**Hybrid Waterfall–Scrum** pada web `SIMARGA`, 3 sprint @ 1 minggu), `refrensi 23.pdf` (TAM/UTAUT **PLS-SEM `n=508`** menuju arsitektur 3-lapis + Scrum/Kanban & CI/CD), dan `refrensi 24.pdf` (*agile* mingguan + modul presensi perawat portal HIS + uji *pre/post* **78.800 kasus**, $P < 0,001$).

---

## 6. Hasil Pengujian Berdasarkan Bukti Aktual

Demi menjaga integritas ilmiah, status pengujian dipisahkan secara tegas berdasarkan bukti yang tersedia pada [Checklist_Pengujian_Ulang_QuickPresensi.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Checklist_Pengujian_Ulang_QuickPresensi.md) dan catatan historis [Laporan_Uji_Performa.md](file:///C:/Users/dsp/.gemini/antigravity/brain/1fab24da-848c-497c-8428-890c9818063d/Laporan_Uji_Performa.md):

### 6.1 Rekap Status Pengujian Ulang Versi Terbaru (`13 Desember 2026`, Total `30` Skenario)

| Kategori Pengujian | Lulus *(Dengan Bukti Alat)* | Lulus *(Konfirmasi Penguji, Tanpa Lampiran Bukti)* | Gagal | Perlu Konfirmasi | Belum Diuji | Total |
|---|---:|---:|---:|---:|---:|---:|
| 1. Tampilan (UI) & Responsivitas | 7 (`No. 1–7`) | 0 | 0 | 1 (`No. 8`) | 0 | **8** |
| 2. Pengujian Fungsional | 0 | 9 (`No. 9–17`) | 0 | 0 | 0 | **9** |
| 3. Integrasi Supabase | 0 | 3 (`No. 18–20`) | 0 | 0 | 1 (`No. 21`) | **4** |
| 4. QR Code Dinamis | 1 (`No. 22`) | 0 | 0 | 4 (`No. 23–26`) | 0 | **5** |
| 5. Validasi Lokasi Haversine | 1 (`No. 27`) | 0 | 1 (`No. 29`) | 1 (`No. 28`) | 1 (`No. 30`) | **4** |
| **Total** | **9** | **12** | **1** | **6** | **2** | **30** |

### 6.2 Rincian Hasil per Tingkat Pembuktian
1. **Terbukti via Verifikasi Alat (`9` skenario Lulus dengan artefak terukur):**
   - **UI & Responsivitas (`No. 1–7` via Chrome Headless CDP pada data mock):** Ke-12 halaman HTML (14 skenario) ter-render bersih dengan `errors = 0`, `overflowX = false` (`scrollWidth === clientWidth`) pada resolusi desktop **`1440x900`** maupun mobile **`375x812`** (`scrollW = 375, clientW = 375`), 5 canvas Chart.js tampil di `dashboard.html`, dan seluruh 6 halaman panel admin menampilkan tombol drawer menu mobile.
   - **Render QR Proyektor (`No. 22` via Chrome Headless CDP pada data mock):** Kanvas QR (`#qrcode-canvas canvas`) dan `countdownBar` pada `layar-qr.html` terbentuk tanpa error console.
   - **Uji Unit Matematis Haversine (`No. 27` via Node.js pada `js/geo.js`):** Evaluasi `GeoModule.calculateHaversine` untuk dua koordinat identik menghasilkan `0 m`, dan pasangan `(-7.1706, 113.4735)` vs `(-7.1715, 113.4735)` menghasilkan `100 m` ($R = 6.371.000\text{ m}$).
2. **Dikonfirmasi Langsung oleh Penguji Tanpa Lampiran Bukti Visual/Log (`12` skenario Lulus — `No. 9–20`):**
   - Penguji mengonfirmasi keberhasilan login pasca-perbaikan kata sandi (`No. 9`), validasi input negatif & logout (`No. 10`), registrasi admin baru (`No. 11`), pembuatan & filter *Acara Umum* 4 jenjang (`No. 12`), *Absensi Sekolah* target kelas (`No. 13`), CRUD data siswa & mode *read-only* Super Admin (`No. 14`), form publik dinamis & cegah duplikasi (`No. 15`), rekap mode Sekolah/Seminar & ekspor CSV (`No. 16`), monitoring pengguna/Super Admin (`No. 17`), serta koneksi live Supabase, persistensi CRUD, dan isolasi multi-tenancy (`No. 18–20`). *Catatan publikasi:* bukti screenshot/log perlu dilampirkan sebelum disitasi sebagai bukti empiris tertulis.
3. **Kegagalan Teramati (`1` skenario Gagal — `No. 29`):**
   - Validasi lokasi Haversine `50 m` masih digunakan tetapi **terkadang memblokir/gagal memvalidasi lokasi meski pemindaian dilakukan di dekat laptop/panitia**, sejalan dengan temuan statis titik pusat tetap `(-7.1706, 113.4735)` pada `PresensiController.php` serta fluktuasi akurasi GPS dalam ruangan.
4. **Skenario Perlu Konfirmasi (`6` skenario — `No. 8, 23–26, 28`) & Belum Diuji (`2` skenario — `No. 21, 30`):**
   - Pada `No. 23`, rotasi otomatis QR **10 detik** sudah dikonfirmasi berfungsi oleh penguji, namun respons *Jeda QR* / *Kunci Sesi* serta bukti visual belum dilampirkan; demikian pula interaksi komponen UI (`No. 8`), pengaturan *Host IP* Wi-Fi (`No. 24`), scan kamera smartphone (`No. 25`), sinkronisasi live feed `scanner.html` (`No. 26`), dan pengambilan koordinat GPS aktual (`No. 28`).
   - Dua skenario belum pernah diuji pada versi terbaru: uji performa/latensi ulang pasca-pembaruan (`No. 21`) dan eksekusi jalur fallback `targetLat`/`targetLon` pada `js/presensi.js` saat `userLat`/`userLon = null` (`No. 30`).
5. **Data Performa Historis (`Laporan_Uji_Performa.md`, `1 Desember 2026` — *Pra-Pembaruan Tampilan & Autentikasi*):**
   - Skor kesiapan performa kala itu **72/100** dengan infrastruktur produksi CDN Netlify pada `/absen.html` menangani **50 pengguna simultan** (`150` total request) dengan **`0% error`**, throughput **`63,27 req/s`**, latensi rata-rata **`398,7 ms`** (`P95 = 1.209,7 ms`), serta simulasi komputasi JS klien hingga `10.000` siswa / `50.000` log presensi selesai di bawah **`10 ms`**. Suite Laravel `php artisan test` mencatat **`2 passed (2 assertions)`** dalam `8.876 ms`. Namun laporan ini juga menemukan hambatan ukuran `img/logo.png` (`378,08 KB`), *Long Tasks* JIT `cdn.tailwindcss.com` (`333–754 ms`), serta kegagalan DNS sementara pada Supabase saat tanggal uji tersebut (`ENOTFOUND`), sehingga **tidak boleh diklaim sebagai pengukuran versi pasca-pembaruan sebelum uji ulang `No. 21` dilaksanakan**.

---

## 7. Research Gap, Keterbatasan Sistem, & Kontribusi Penelitian

### 7.1 Research Gap
1. Ketergantungan sistem presensi QR dinamis & geofencing terbaru (`refrensi 5, 6, 8, 13`) pada instalasi aplikasi seluler *native* serta pengikatan perangkat keras menimbulkan friksi adopsi bagi peserta acara insidental; sementara aplikasi web eksisting (`refrensi 2, 9, 12`) belum menggabungkan proyektor rotasi cepat 10 detik dengan mode presensi ganda (*Acara Umum* 4 jenjang dan *Absensi Sekolah* berfilter kelas) dalam satu arsitektur *cloud* BaaS.
2. Penerapan algoritma Haversine radius 50 m pada lingkungan ruang tertutup terbukti rentan terhadap *GPS drift* (`refrensi 6`) dan lonjakan *False Rejection Rate* hingga **20,30%–84,80%** saat akurasi GPS browser memburuk (`refrensi 9`), sehingga mekanisme keseimbangan keamanan–kelancaran absen masih terbuka untuk dikaji.
3. Banyak studi presensi dan pengembangan web sebelumnya tidak menyajikan pengujian performa server/konkurensi yang terukur (`refrensi 1, 12, 13, 14`) atau hanya melaporkan desain/prototipe tanpa validasi empiris lapangan (`refrensi 16, 19, 22`).

### 7.2 Keterbatasan Sistem QuickPresensi
1. **Kendala Validasi Lokasi Haversine:** Haversine masih digunakan namun terkadang memicu kegagalan/penolakan lokasi meski pemindaian dilakukan di dekat laptop/panitia (dipicu koordinat acuan tetap `-7.1706, 113.4735` pada `PresensiController.php`, ketidakakuratan GPS dalam ruangan, serta ketidaksinkronan logika lokasi antara `quickpresensi` Laravel dengan `quickpresensi-web`, termasuk variabel fallback `targetLat`/`targetLon` tak terdefinisi di baris 109–110 `quickpresensi-web/js/presensi.js`).
2. **Keamanan Token Rotasi Sisi Server Belum Lengkap:** Meskipun QR Code dinamis berubah otomatis setiap **10 detik** di proyektor, validasi *server-side* belum menerapkan tanda tangan kriptografis (`HMAC`), penyimpanan *nonce* sekali pakai, dan penolakan ketat token lewat 10 detik (serta URL QR di `layar-qr.html` saat ini masih `?id=<id_kegiatan>` tanpa parameter token).
3. **Bukti Empiris & Pengukuran Kualitas Terstandar Belum Lengkap:** Pengujian ulang versi terbaru masih menyisakan `1` kegagalan (`No. 29`), `6` skenario perlu konfirmasi/bukti (`No. 8, 23–26, 28`), `2` skenario belum diuji (`No. 21, 30`), `12` skenario fungsional/Supabase yang belum dilampiri screenshot/log, serta belum dilakukannya survei kegunaan/kualitas terstandar (**SUS**, **ISO 25010**, atau uji reliabilitas **Cronbach's alpha**) maupun uji beban ulang pasca-pembaruan.
4. **Higienitas Kode & Aset (`quickpresensi-web`):** Masih ditemukan duplikasi file JS di root dan folder `js/`, perbedaan isi `data-siswa.js` vs `js/data-siswa.js`, serta aset `img/logo.png` (`378,08 KB`) dan `cdn.tailwindcss.com` yang berpotensi memperlambat muat awal bila belum dioptimasi.

### 7.3 Kontribusi Penelitian
1. **Pengembangan Aplikasi Web Presensi Multi-Mode Bebas Instalasi (*Zero-Install Web*):** Menghadirkan portal presensi web responsif (`12` halaman HTML teruji bebas error console & bebas horizontal *overflow* pada `1440x900` dan `375x812` dengan data mock) yang mendukung *Acara Umum* dinamis 4 jenjang serta *Absensi Sekolah* berfilter kelas dan rekap ekspor CSV.
2. **Implementasi Proyektor QR Code Dinamis Interval 10 Detik dengan Kontrol Sesi Langsung:** Menyediakan rotasi token otomatis tiap **10 detik**, bilah hitung mundur, kontrol *Jeda/Lanjut QR* dan *Kunci Sesi*, serta daftar hadir *real-time*, dengan interval pembaruan tampilan lebih cepat daripada rotasi 20–60 detik di literatur (`refrensi 5, 9, 13`).
3. **Identifikasi & Pembuktian Empiris Kendala Lapangan Haversine 50 Meter:** Mendokumentasikan perilaku implementasi algoritma Haversine ($R = 6.371.000\text{ m}$, radius `50 m`) beserta kendala nyata penolakan lokasi di lingkungan tertutup — mengonfirmasi secara praktis temuan *GPS drift* (`refrensi 6`) dan *false rejection* (`refrensi 9`) sebagai pijakan perbaikan mekanisme toleransi lokasi pada riset lanjutan.
4. **Kerangka Audit & Roadmap Validasi Siap Publikasi:** Menyajikan sintesis 21 referensi terkini (2020–2026) dan dokumentasi uji berbasis bukti yang memisahkan klaim terverifikasi dari item yang masih membutuhkan pembuktian lapangan.

---

## 8. Panduan Pemetaan Dokumen ke Artikel Jurnal JuTISI (`JutisiTemplate2026-lengkap -V4.docx`)

Mengacu pada aturan [Ringkasan_Studi_Artikel_JUTISI.md](file:///C:/Users/dsp/.gemini/antigravity/brain/1fab24da-848c-497c-8428-890c9818063d/Ringkasan_Studi_Artikel_JUTISI.md), berikut pemetaan siap pakai dan prasyarat sebelum pengiriman naskah:

1. **Kepatuhan Format Wajib JuTISI:**
   - Kertas A4 **1 kolom**, margin Atas `1,9 cm`, Bawah `4,3 cm`, Kiri `2,0 cm`, Kanan `1,43 cm`; panjang naskah **`7–15` halaman** (`3.500–7.500` kata); tanpa nomor halaman/header/footer/tautan hyperlink.
   - Judul Indonesia & Inggris masing-masing maks. **12 kata**; Abstrak maks. **250 kata** (tanpa sitasi); `3–5` kata kunci dipisah `;` **diurutkan abjad**.
   - Gaya teks: Times New Roman `10 pt`, spasi `1.0`, *justified*; **dilarang** memakai kata *"penulis"*, *"peneliti"*, *"saya"*, *"di atas"*, *"di bawah"*, *"dst."* (gunakan rujukan eksplisit `Gambar 1`, `Tabel 1`).
   - Daftar Pustaka: minimal **15 pustaka** (10 tahun terakhir, gaya **IEEE** `[1]`, `[2]`, font `8 pt`, dikelola **Mendeley** + file `.bibtex`). Dari 21 berkas di folder `Refrensi` (2020–2026), seluruhnya memenuhi rentang 10 tahun.
2. **Peta Struktur Bab JuTISI:**
   - **`I. PENDAHULUAN`** *(tanpa sub-bab)*: Masalah absensi manual & celah QR statis; sintesis literatur QR dinamis (`5, 6, 8, 9, 12, 13`), Haversine (`6, 9`), dan Agile Scrum (`17, 19–22`); *research gap* (Bagian 7.1); tujuan dan kebaruan/kontribusi (Bagian 1 & 7.3).
   - **`II. METODE PENELITIAN`**: Tahapan pengembangan Agile Scrum / Hybrid Waterfall–Scrum (Bagian 3); arsitektur sistem & skema data (Bagian 2); alur kerja proyektor QR dinamis **10 detik** dan perhitungan **Haversine** $R = 6.371.000\text{ m}$ radius `50 m` (Bagian 4); rancangan instrumen pengujian (checklist 30 skenario + metrik ukur).
   - **`III. HASIL DAN PEMBAHASAN`**: Tangkapan layar UI hasil implementasi *Campus Portal* (resolusi min. `300 dpi`, tanpa *solid gradient* yang dilarang pada diagram konseptual); hasil uji responsivitas CDP (`1440x900` & `375x812`), unit Haversine (`0 m` & `100 m`), rotasi QR `10 detik`, analisis jujur atas **kendala validasi lokasi Haversine (`No. 29`)** dikaitkan dengan `refrensi 6` & `9`, serta keterbatasan sistem (Bagian 7.2).
   - **`IV. SIMPULAN`** *(1 paragraf penuh tanpa butir-butir)*: Menjawab tujuan berdasarkan hasil nyata yang terverifikasi serta rencana pengembangan lanjutan (perbaikan mekanisme Haversine adaptif, validasi token *server-side*, dan evaluasi *SUS / ISO 25010 / load test*).
3. **Aksi Wajib Peneliti Sebelum Menulis Draft Final Bab III (Agar Tidak Ada Klaim Tanpa Bukti):**
   - Melengkapi lampiran screenshot/log untuk **12 skenario** konfirmasi (`No. 9–20`) dan mengonfirmasi **6 skenario** (`No. 8, 23–26, 28`).
   - Menjalankan kembali **uji performa & beban (`No. 21`)** pada versi UI terbaru apabila metrik performa (TTFB, LCP, *throughput* `req/s`) hendak disajikan di Bab III.
   - Mengatasi atau mendokumentasikan secara terukur **kendala Haversine (`No. 29`)** beserta perbaikan bug `targetLat`/`targetLon` (`No. 30`), dan—jika memungkinkan—melakukan survei pengguna singkat menggunakan instrumen **SUS** (`refrensi 2`), **ISO 25010** (`refrensi 14`), atau **Cronbach's alpha** (`refrensi 20`) dengan responden nyata.

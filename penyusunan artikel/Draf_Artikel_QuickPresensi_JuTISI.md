<!--
Catatan Penyusunan Draf (Tidak untuk Disalin ke Naskah Final):
- Mengacu pada template Jurnal Teknik Informatika dan Sistem Informasi (JuTISI) 2026 (`JutisiTemplate2026-lengkap -V4.docx`):
  * Kertas A4 satu kolom, margin Atas 1,9 cm, Bawah 4,3 cm, Kiri 2,0 cm, Kanan 1,43 cm, panjang total naskah 7–15 halaman (3.500–7.500 kata).
  * Times New Roman 10 pt, spasi tunggal (1.0), rata kiri-kanan (justified), baris pertama setiap alinea menjorok ke dalam.
  * Bab I. PENDAHULUAN tidak boleh memiliki sub-bab.
  * Teks naskah bebas dari kata terlarang ("penulis", "peneliti", "saya", "di atas", "di bawah", "dst.").
  * Sitasi berurutan gaya IEEE [1]–[21] disusun dari 21 PDF terinventarisasi (`Refrensi/`), serta data sistem diselaraskan dengan `Analisis_Literatur_QuickPresensi.md`, `Ringkasan_Final_Penelitian_QuickPresensi.md`, dan `Checklist_Pengujian_Ulang_QuickPresensi.md`.
-->

# Sistem Presensi Berbasis Web dengan QR Code Dinamis dan Algoritma Haversine

*(Title in English — maksimal 12 kata:)*

# Web-Based Attendance System Using Dynamic QR Codes and the Haversine Algorithm

**[Nama Lengkap Penulis 1]**<sup>1*</sup>, **[Nama Lengkap Penulis 2]**<sup>2</sup>
<sup>1</sup>*Program Studi [...], Nama Universitas [...], Alamat, Kota, Kode Pos, Negara* (`email1@domain.ekstensi`)
<sup>2</sup>*Program Studi [...], Nama Universitas [...], Alamat, Kota, Kode Pos, Negara* (`email2@domain.ekstensi`)

---

***Abstrak*** — *[Draf bagian Abstrak diisi setelah Bab II–IV lengkap; maksimal 250 kata, memuat tujuan, metode, temuan penting, dan simpulan tanpa sitasi pustaka].*

***Kata kunci***— *algoritma Haversine; aplikasi web; presensi digital; QR Code dinamis; Scrum* *(maksimal 5 istilah, diurutkan secara abjad).*

---

***Abstract*** — *[English abstract placeholder up to 250 words, written after Results and Conclusion are finalized, without citations].*

***Keywords***— *attendance system; dynamic QR code; Haversine algorithm; Scrum; web application* *(sorted alphabetically).*

---

## I. PENDAHULUAN

Pencatatan kehadiran peserta merupakan indikator mendasar dalam pengelolaan kegiatan akademik maupun organisasi, baik pada perkuliahan, pembelajaran sekolah, praktikum, maupun seminar, karena tingkat kehadiran berkaitan erat dengan evaluasi partisipasi, kepatuhan regulasi institusi, dan perencanaan kegiatan [1], [2]. Meskipun memiliki peran strategis, proses presensi di banyak institusi masih dijalankan secara konvensional melalui lembar tanda tangan kertas, pemanggilan nama secara lisan (*roll call*), serta pemindahan data secara manual ke lembar kerja digital [1], [2]. Praktik pencatatan manual tersebut menyita waktu efektif kegiatan, terutama pada kelas atau acara berkapasitas besar yang dapat menghabiskan puluhan menit untuk verifikasi daftar hadir [1], [2]. Selain lambat, pencatatan konvensional rentan terhadap kesalahan rekapitulasi, kehilangan arsip fisik, keterlambatan pelaporan analitik, serta penyalahgunaan berupa penitipan tanda tangan oleh rekan yang tidak hadir [1]–[3].

Berbagai solusi presensi otomatis telah dikembangkan untuk mengatasi kelemahan sistem manual, antara lain menggunakan kartu *Radio Frequency Identification* (RFID) dan perangkat biometrik seperti pemindai sidik jari maupun pengenalan wajah [1], [3]–[5]. Pengujian presensi biometrik sidik jari berbasis mikrokontroler menunjukkan percepatan waktu catat hingga 3,1 detik per peserta dibandingkan 15,4 detik secara manual [3], sementara sistem presensi karyawan berbasis pengenalan wajah dan kartu QR memperoleh nilai rata-rata evaluasi kualitas ISO 25010 sebesar 4,72 dari 5 [5]. Namun demikian, sistem RFID dan biometrik memiliki kendala investasi perangkat keras khusus, biaya pemeliharaan, ketergantungan pada stasiun pemindai tetap, antrean peserta pada pintu masuk, kekhawatiran kontak fisik serta privasi data biometrik menurut regulasi perlindungan data seperti GDPR, sementara kartu RFID tetap rentan dipindahtangankan antarpeserta [1], [4], [5]. Sebagai alternatif ekonomis tanpa perangkat keras tambahan, pemanfaatan kode *Quick Response* (QR) melalui perangkat pribadi peserta (*Bring Your Own Device* / BYOD) mulai banyak diterapkan pada portal web ujian maupun aplikasi seluler [6]–[8]. Meskipun praktis, penggunaan QR Code statis atau tidak terenkripsi membuka celah kecurangan jarak jauh karena gambar kode dapat dipotret dan dikirimkan kepada peserta yang tidak berada di lokasi kegiatan [1], [6], [7], [9]. Di sisi lain, sistem presensi yang mewajibkan pemasangan aplikasi seluler *native* sering menghadapi hambatan adopsi berupa keterbatasan kapasitas perangkat peserta, ketidaksediaan pengguna memasang aplikasi baru untuk kegiatan insidental, serta kebingungan autentikasi akun saat penggunaan awal [4]. Sejalan dengan hasil pemodelan perilaku pengguna berbasis PLS-SEM pada 508 responden yang membuktikan bahwa efisiensi, keamanan data, keandalan, kompatibilitas lintas perangkat, dan kondisi fasilitas berpengaruh signifikan terhadap niat adopsi layanan digital [10], desain antarmuka web yang ringkas dan mudah diakses tanpa instalasi aplikasi menjadi faktor penting dalam penerimaan sistem presensi.

Untuk menutup celah penyalahgunaan QR Code statis sekaligus memverifikasi keberadaan fisik peserta di lokasi, penelitian terkini mengombinasikan **QR Code dinamis** dengan pembatasan wilayah geografis (*geofencing*) berbasis **algoritma Haversine** [1], [9], [11], [12]. Mekanisme QR Code dinamis bekerja dengan membatasi masa berlaku atau merotasi token di dalam kode QR secara berkala, misalnya pembaruan payload *Base64* setiap 20 detik yang terintegrasi dengan pengikatan IMEI perangkat dan *geofencing* poligonal algoritma *Ray Casting* [9], penggunaan token unik `UUIDv4` yang dipetakan secara tidak langsung ke sesi *cloud* disertai pengikatan identitas perangkat (`SSAID`/`IDFV`) [1], animasi enam *hash* MD5 yang berganti setiap 500 milidetik [11], token bertanda tangan `HMAC–SHA-1` dengan masa berlaku baku 45 detik dan *nonce* 96-bit [12], pembaruan QR setiap 60 detik yang dipadukan dengan NFC dan *beacon* [4], serta pembuatan QR sesi berbatas waktu yang dilengkapi pengambilan foto langsung [2]. Di sisi verifikasi lokasi, algoritma Haversine digunakan untuk menghitung jarak garis lengkung pada permukaan bumi ($R_E = 6.371.000\text{ m}$) antara koordinat perangkat peserta dan titik lokasi kegiatan guna memblokir pencatatan di luar radius yang diizinkan, seperti ambang batas 50 meter pada aplikasi *AttendEase* [1] maupun aturan sadar-ketidakpastian (*uncertainty-aware geofencing*) yang memperhitungkan galat akurasi horizontal GPS peramban pada protokol *Arkos AttendPro* [12].

Meskipun pendekatan berbasis QR Code dinamis dan algoritma Haversine menawarkan peningkatan keamanan dan efisiensi—seperti pemangkasan waktu presensi 22 mahasiswa dari 3,5 menit menjadi 25 detik [1] atau capaian persetujuan efisiensi sebesar 92,84% pada survei berskala besar terhadap 27.070 responden layanan SaaS berbasis web [2]—berbagai penelitian terdahulu masih menyisakan sejumlah keterbatasan dan kesenjangan penelitian (*research gap*). Pertama, pada studi QR Code terdahulu, sistem sering kali masih bersifat statis atau belum melaporkan hasil pengujian empiris secara terukur [6]–[8], mendistribusikan seluruh larik *hash* MD5 ke perangkat klien sebelum pemindaian sehingga rentan terhadap manipulasi lokal [11], atau tetap membebani peserta dengan unggah foto langsung yang sensitif terhadap koneksi internet lambat serta belum disertai pengujian latensi terkontrol [2]. Kedua, sistem multi-lapis yang menggabungkan QR dinamis dan lokasi seperti *AttendEase* dan solusi berbasis *Ray Casting* umumnya mewajibkan instalasi aplikasi seluler *native*, belum menyediakan panel administrasi web terpadu, serta rentan mengalami penundaan atau batas permintaan basis data *cloud* ketika 150 hingga 200 peserta memindai secara serentak dalam jendela waktu 10–15 detik [1], [4], [9]. Ketiga, validasi lokasi berbasis GPS dan algoritma Haversine di lingkungan nyata terbukti masih menghadapi kendala fisik yang signifikan: sinyal satelit di dalam gedung beton bertulang masif sering mengalami penyimpangan (*GPS drift*) yang mendorong perangkat peserta berada di luar batas radius 50 meter secara keliru [1], sedangkan evaluasi simulasi *Monte Carlo* terhadap jutaan keputusan lokasi menunjukkan bahwa pengetatan parameter akurasi GPS peramban justru dapat melonjakkan *False Rejection Rate* (FRR) hingga 20,30%–84,80% sekaligus tetap membuka celah *compound attack* apabila koordinat peramban dipalsukan [12]. Keempat, ditinjau dari aspek rekayasa perangkat lunak, sebagian studi pengembangan sistem menggunakan pendekatan iteratif **Agile Scrum** ataupun integrasi **Hybrid Waterfall–Scrum** dalam 3–4 *sprint* pendek untuk menjaga adaptasi kebutuhan, manajemen risiko proses, dan evaluasi berkala bersama pemangku kepentingan [13]–[17], namun beberapa kajian masih berhenti pada tahap rancangan konseptual, prototipe awal, atau studi kasus kecil tanpa kelompok kontrol dan pengukuran kualitas menyeluruh [18]–[20]. Di samping itu, literatur presensi umumnya dirancang untuk satu konteks penggunaan tunggal, seperti perkuliahan [1], [7], [9], [11], ujian [6], atau kepegawaian [5], [12], [21], sehingga belum mengakomodasi kebutuhan ganda antara kegiatan terbuka lintas jenjang peserta dengan absensi kelas sekolah tertutup dalam satu platform web.

Berdasarkan kesenjangan tersebut, penelitian ini mengembangkan **QuickPresensi**, sebuah sistem presensi digital berbasis web tanpa kewajiban instalasi aplikasi seluler bagi peserta yang dirancang melalui iterasi pengembangan **Agile Scrum** serta mengintegrasikan proyektor **QR Code dinamis** dan **algoritma Haversine** dengan layanan basis data *cloud* **Supabase**. Secara spesifik, penelitian ini bertujuan untuk: (1) merancang dan mengimplementasikan portal web presensi multi-mode yang responsif untuk melayani *Acara Umum* (dengan formulir dinamis empat kategori jenjang: `Kuliah`, `SMK/MA`, `MTs`, dan `Guru`) serta *Absensi Sekolah* (dengan penyaringan peserta otomatis berdasarkan `target_kelas`, pengelolaan status manual `Hadir`, `Sakit`, `Izin`, dan `Alpa`, serta ekspor laporan CSV); (2) menerapkan modul layar proyektor QR Code dinamis yang berfungsi mengubah token secara otomatis setiap 10 detik dilengkapi kontrol jeda dan kunci sesi serta pembaruan daftar hadir waktu nyata; dan (3) mengevaluasi implementasi QR Code dinamis, perhitungan jarak algoritma Haversine radius 50 meter beserta kendala validasi lokasi aktual yang muncul dalam pemakaian nyata, serta keterverifikasian antarmuka dan fungsionalitas sistem secara objektif berdasarkan bukti uji.

Kontribusi utama penelitian ini terletak pada empat aspek yang teramati langsung dari hasil implementasi dan audit sistem. Pertama, QuickPresensi menghadirkan arsitektur web *zero-install* bermodel multi-tenancy pada satu platform yang menyatukan pengelolaan acara terbuka lintas jenjang dan absensi kelas sekolah tertutup, dilengkapi verifikasi tampilan bebas galat konsol dan bebas luapan horizontal pada 12 halaman antarmuka HTML di ukuran layar desktop (`1440×900`) maupun seluler (`375×812`). Kedua, mekanisme layar proyektor QR Code dinamis menyediakan rotasi token visual berinterval 10 detik yang lebih rapat dibandingkan siklus 20–60 detik pada beberapa studi terdahulu [4], [9], [12], sekaligus mengidentifikasi secara transparan aspek penguatan verifikasi token sisi server yang masih diperlukan pada pengembangan lanjutan. Ketiga, penelitian ini mendokumentasikan secara jujur perilaku aktual algoritma Haversine radius 50 meter yang masih digunakan dalam sistem beserta kendala validasi lokasi yang terkadang memblokir pemindaian di sekitar lokasi penyelenggara, sehingga memberikan konfirmasi praktis atas temuan *GPS drift* dan sensitivitas akurasi dalam ruangan pada literatur [1], [12]. Keempat, penelitian ini menyajikan inventarisasi pustaka mutakhir serta kerangka evaluasi berbasis bukti yang memisahkan fitur terverifikasi perangkat uji, hasil konfirmasi pengguna, kegagalan yang teridentifikasi, dan agenda pengujian lanjutan sebelum penyempurnaan sistem berikutnya.

---

## II. METODE PENELITIAN

### *A. Rancangan Penelitian dan Tahapan Agile Scrum*

Penelitian ini menggunakan pendekatan rekayasa perangkat lunak iteratif **Agile Scrum** yang berorientasi pada pengembangan fitur secara inkremental dan penyesuaian berkelanjutan berdasarkan umpan balik pemangku kepentingan [13]–[16]. Pemilihan kerangka Agile Scrum didasarkan pada kebutuhan proyek QuickPresensi yang mengalami beberapa penyesuaian alur fungsional secara bertahap—seperti penambahan mode presensi lintas jenjang, penyaringan kelas otomatis, pemisahan tampilan rekapitulasi, serta penyederhanaan antarmuka web—sembari tetap menjaga fondasi perancangan skema basis data yang terstruktur di tahap awal sebagaimana pendekatan integratif pada [15] dan mempertimbangkan pengelolaan risiko proses selama iterasi [17].

Mengacu pada siklus hidup Scrum pada literatur pengembangan sistem web [13]–[15], tahapan pengembangan sistem QuickPresensi diorganisasikan ke dalam empat aktivitas inti. Tahap pertama adalah perumusan **Product Backlog** dari kebutuhan fungsional pengelola kegiatan (admin/panitia dan super admin) serta peserta presensi, meliputi manajemen akun berbasis peran, pengelolaan sesi kegiatan, layar proyektor QR dinamis, pemindaian/pengisian form kehadiran publik, serta pelaporan rekapitulasi. Tahap kedua adalah **Sprint Planning dan Eksekusi Iteratif**, yaitu pemecahan daftar kebutuhan menjadi modul-modul fungsional yang diimplementasikan secara bertahap sebagaimana tercantum pada Tabel 1. Tahap ketiga adalah **Sprint Review**, berupa pemeriksaan antarmuka serta uji coba langsung fitur pada lingkungan pengembangan dan produksi untuk mengidentifikasi celah fungsional (seperti penyempurnaan pemisahan rekap seminar dan rekap sekolah, perbaikan alur masuk sistem, serta pengamatan kendala validasi GPS di dekat perangkat penyelenggara). Tahap keempat adalah **Sprint Retrospective dan Pemeliharaan**, yaitu evaluasi kendala teknis serta penetapan perbaikan pada siklus berikutnya, termasuk penyeragaman desain *Campus Portal* pada seluruh 12 halaman antarmuka web.

**TABEL 1.** Pemetaan Modul Aplikasi pada Tahapan Pengembangan Iteratif

| Iterasi / Tahap                                 | Fokus Backlog Modul Utama                                                                                     | Keluaran Teramati pada Kode Sumber                                                                                                                                                                   |
| :---------------------------------------------- | :------------------------------------------------------------------------------------------------------------ | :--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Iterasi 1 *(Fondasi Sistem & Keamanan Dasar)* | Skema basis data, autentikasi peran, dashboard awal, proyektor QR dinamis 10 detik, dan modul jarak Haversine | Skema `supabase_schema.sql`, migrasi Laravel (`kegiatan`, `presensi`), modul `js/auth.js`, `layar-qr.html` / `layar-qr.blade.php`, `js/geo.js`, dan `PresensiController.php`         |
| Iterasi 2 *(Fitur Multi-Mode & Rekapitulasi)* | Form dinamis 4 jenjang *Acara Umum*, filter kelas *Absensi Sekolah*, pemisahan mode rekap, dan ekspor CSV | Pembaruan `kegiatan.js`, `absen.js` (`Kuliah`, `SMK/MA`, `MTs`, `Guru`, filter `target_kelas`), `rekap.js` (status manual & filter seminar), dan `presensi.js` (*UTF-8 BOM CSV*) |
| Iterasi 3 *(Redesign UI & Pengujian Ulang)*   | Penyederhanaan tata letak *Campus Portal*, perbaikan sesi autentikasi, dan audit kualitas antarmuka         | Pembaruan CSS/HTML 12 halaman web beraksen biru tua (`#1e3a8a`), verifikasi Chrome Headless CDP, dan penyusunan dokumen uji ulang (`30` skenario)                                                |

Karena repositori perangkat lunak tidak menyimpan log manajemen proyek per sprint secara eksplisit, rincian kuantitatif manajemen tim berikut ditandai untuk dilengkapi sebelum finalisasi naskah: `*[Perlu konfirmasi: komposisi peran tim Scrum (Product Owner, Scrum Master, Development Team), durasi baku tiap sprint beserta rentang tanggal pelaksanaan setiap iterasi pada Tabel 1, serta bobot estimasi backlog apabila menggunakan Planning Poker]`*.

### *B. Arsitektur Sistem dan Teknologi yang Digunakan*

Berdasarkan inspeksi kode sumber proyek, QuickPresensi tersusun atas dua basis implementasi yang saling melengkapi, yaitu aplikasi web statis berarsitektur *Backend-as-a-Service* (`quickpresensi-web`) dan implementasi *server-side* berbasis kerangka kerja MVC (`quickpresensi`). Pada implementasi `quickpresensi-web`, lapisan antarmuka pengguna dibangun menggunakan **HTML5**, **Tailwind CSS** (`cdn.tailwindcss.com` beserta lembar gaya lokal `css/custom-theme.css`), **JavaScript (ES6+)**, dan jenis huruf **Inter** untuk 12 halaman utama (`index.html`, `login.html`, `register.html`, `dashboard.html`, `kegiatan.html`, `data-siswa.html`, `monitoring-pengguna.html`, `rekap.html`, `superadmin.html`, `layar-qr.html`, `absen.html`, serta `scanner.html`). Visualisasi data pada `dashboard.html` memanfaatkan pustaka **Chart.js** untuk lima grafik ringkasan, pemilih tanggal di `kegiatan.html` menggunakan **Flatpickr** lokalisasi bahasa Indonesia, pembangkitan kanvas QR di proyektor menggunakan **`qrcodejs` v1.0.0** (`qrcode.min.js`), serta pemindaian kamera peramban pada `scanner.html` memanfaatkan pustaka **`html5-qrcode`**.

Lapisan data dan autentikasi pada `quickpresensi-web` terintegrasi dengan layanan awan **Supabase Cloud** melalui pustaka `@supabase/supabase-js` v2 (`byrhyqfvuwinwydhyywq.supabase.co`), sedangkan berkas web statis di-*deploy* pada jaringan **Netlify** (`presensicepatkilat.netlify.app`). Skema basis data PostgreSQL (`supabase_schema.sql`) mendefinisikan tabel `profiles` (terhubung ke `auth.users` dengan peran `superadmin`/`super_admin`, `admin`, dan `peserta`), `kegiatan` (isolasi kepemilikan melalui kolom `id_panitia`), `mahasiswa`, `presensi` (dilengkapi kendala unik `unique_kegiatan_nim` pada kombinasi `id_kegiatan` dan `nim`), dan `user_activities`, disertai dukungan tabel `master_peserta` dan kolom tambahan (`tipe_presensi`, `jenjang`, `target_kelas`, `data_tambahan`, `status_kehadiran`) yang diakses modul JavaScript. Kebijakan *Row-Level Security* (RLS) serta fungsi `is_superadmin()` dan `is_admin()` membatasi agar admin reguler hanya mengelola sesi kegiatannya sendiri, sedangkan *super admin* dapat memantau keseluruhan sistem. Sementara itu, basis kode `quickpresensi` menggunakan **PHP `^8.3`** (tercatat PHP `8.3.30` pada lingkungan uji) dan kerangka kerja **Laravel `^13.17`** dengan `29` rute web terstruktur (pola MVC melalui model `Kegiatan`, `Mahasiswa`, `Presensi`, `User`, `UserActivity` dan lima pengendali `AuthController`, `KegiatanController`, `PresensiController`, `UserMonitoringController`, serta `SuperAdminController`), migrasi basis data relasional, dan pustaka uji **PHPUnit `^12.5.12`**. Ringkasan tumpukan teknologi teramati disajikan pada Tabel 2. `*[Perlu konfirmasi: penegasan lingkup implementasi final yang akan dilaporkan sebagai sistem produksi utama pada Bab III—apakah berfokus penuh pada versi web Supabase/Netlify (`quickpresensi-web`) atau mencakup pula penerapan versi Laravel (`quickpresensi`)]*`.

**TABEL 2.** Spesifikasi Teknologi Aktual pada Basis Kode QuickPresensi

| Lapisan Sistem           | Implementasi `quickpresensi-web` (Web & Cloud BaaS)                                                                         | Implementasi `quickpresensi` (Laravel MVC)                                               |
| :----------------------- | :---------------------------------------------------------------------------------------------------------------------------- | :----------------------------------------------------------------------------------------- |
| Antarmuka & Gaya         | HTML5, JavaScript ES6+, Tailwind CSS (CDN), `custom-theme.css`, Flatpickr, Chart.js                                         | Blade Templates, Tailwind CSS, Vite                                                        |
| Modul QR & Kamera        | `qrcodejs@1.0.0` (`layar-qr.html`), `html5-qrcode` (`scanner.html`)                                                   | `qrcodejs` (`layar-qr.blade.php`), `html5-qrcode` (`scanner.blade.php`)            |
| Backend & Logika Bisnis  | Skrip modular klien (`js/auth.js`, `js/kegiatan.js`, `js/presensi.js`, `js/absen.js`, `js/rekap.js`, `js/geo.js`) | PHP `^8.3`, Laravel `^13.17` (`29` route, 5 Controller, 5 Model)                     |
| Basis Data & Waktu Nyata | Supabase Cloud (PostgreSQL, Auth, RLS, Realtime `postgres_changes`)                                                         | Basis data relasional via Laravel Eloquent & Migrations (`kegiatan`, `presensi`, dll.) |
| *Hosting* & Pengujian  | Netlify CDN, Chrome Headless (CDP), Node.js                                                                                   | Lingkungan lokal/server PHP, PHPUnit `^12.5.12`                                          |

### *C. Implementasi QR Code Dinamis dan Algoritma Haversine*

Mekanisme keamanan sesi presensi pada QuickPresensi mengintegrasikan tampilan **QR Code dinamis** pada sisi proyektor panitia dan perhitungan jarak **algoritma Haversine** saat validasi lokasi peserta, sebagaimana diilustrasikan alur konseptualnya pada Gambar 1.

1. *Implementasi QR Code Dinamis (Rotasi 10 Detik):* Pada halaman `layar-qr.html` dan `layar-qr.blade.php`, layar proyektor merender matriks QR berukuran persegi (`300×300` piksel dengan tingkat koreksi kesalahan `CorrectLevel.M` pada `layar-qr.html` dan `CorrectLevel.H` pada `layar-qr.blade.php`) disertai pewaktu mundur `secondsLeft = 10` detik. Setiap 10 detik sekali, fungsi penjadwal interval (`setInterval` tiap `1000 ms`) membangkitkan token baru berformat `'SEC-' + Math.random().toString(36).substring(2, 8).toUpperCase()`, memperbarui tampilan kanvas QR melalui `qrcodeObj.makeCode(...)`, dan menyegarkan bilah indikator hitung mundur (`countdownBar`). Panitia dapat menghentikan sementara rotasi melalui tombol **Jeda QR / Lanjut QR**, mengunci sesi permanen melalui tombol **Kunci Sesi**, serta memantau daftar peserta hadir secara langsung melalui kanal **Supabase Realtime** (`postgres_changes` di `layar-qr.html`) maupun *polling* tiap 4 detik (`/api/live-feed/{id}` di `layar-qr.blade.php`). Perbedaan teknis yang tercatat pada kode adalah payload QR di `layar-qr.blade.php` memuat `kegiatan_id=<id>&token=<token>`, sedangkan `layar-qr.html` menyematkan URL `absen.html?id=<id_kegiatan>` (dengan opsi pengaturan `QP_HOST_OVERRIDE` untuk jaringan Wi-Fi lokal) serta menampilkan token 10 detik secara visual pada proyektor; di sisi lain, mekanisme penyimpanan *nonce* terpakai dan penolakan otomatis token kedaluwarsa berbasis kriptografi di server sebagaimana protokol [12] belum diterapkan penuh pada kedua basis kode.
2. *Implementasi Algoritma Haversine dan Toleransi Waktu:* Pengukuran jarak antara titik posisi peserta $(\phi_1, \lambda_1)$ dan titik pusat lokasi kegiatan $(\phi_2, \lambda_2)$ memakai formula **Haversine** sebagaimana dirumuskan dalam Persamaan (1)–(3) merujuk pada [1] dan [12], dengan nilai jari-jari rata-rata bumi $R_E = 6.371.000\text{ meter}$ serta batas radius penerimaan **`MAX_RADIUS_METER = 50` meter** terhadap koordinat acuan (`-7.1706, 113.4735`).

$$
\Delta\phi = (\phi_2 - \phi_1)\frac{\pi}{180}, \qquad \Delta\lambda = (\lambda_2 - \lambda_1)\frac{\pi}{180} \tag{1}
$$

$$
a = \sin^2\left(\frac{\Delta\phi}{2}\right) + \cos\left(\phi_1\frac{\pi}{180}\right)\cos\left(\phi_2\frac{\pi}{180}\right)\sin^2\left(\frac{\Delta\lambda}{2}\right) \tag{2}
$$

$$
c = 2\,\text{atan2}\left(\sqrt{a},\sqrt{1-a}\right), \qquad d = R_E \cdot c \tag{3}
$$

Pada implementasi `PresensiController.php` (Laravel, baris 130–164 dan 373–385), fungsi `calculateHaversine` dijalankan di server menggunakan `W3C Geolocation API` dari `scanner.blade.php` (`enableHighAccuracy: true`, `timeout: 10000 ms`) untuk menolak permintaan peserta non-admin jika $d > 50\text{ m}$ atau koordinat GPS kosong. Pada basis kode `quickpresensi-web`, fungsi `GeoModule.calculateHaversine` tetap tersimpan di `js/geo.js` beserta konstanta `MAX_RADIUS_METER = 50` di `js/config.js`, namun pada jalur pemanggilan klien terkini (`js/geo.js`, `absen.js`, dan `js/presensi.js`) pengumpulan koordinat GPS berada dalam mode nonaktif (`jarakMeter = 0`) dan terdapat referensi variabel `targetLat`/`targetLon` yang belum didefinisikan pada blok *fallback* `js/presensi.js` baris 109–110. Ketika presensi lolos validasi, sistem memeriksa keunikan pasangan `(id_kegiatan, nim)` untuk menolak duplikasi dan menetapkan status `hadir` (tepat waktu) atau `terlambat` menggunakan toleransi **15 menit** dari `waktu_mulai` kegiatan.

*Gambar 1. Diagram alir mekanisme proyektor QR Code dinamis (10 detik) dan validasi lokasi algoritma Haversine pada QuickPresensi. [Catatan persiapan naskah: siapkan gambar diagram alir beresolusi minimal 300 dpi dengan warna solid tanpa gradasi sesuai pedoman JuTISI].*

### *D. Metode Pengujian Aplikasi*

Pengujian QuickPresensi dirancang untuk memverifikasi keandalan antarmuka, fungsionalitas inti, integrasi basis data *cloud*, rotasi QR Code dinamis, dan penerapan algoritma Haversine melalui protokol bertingkat yang terdokumentasi dalam `30` skenario uji pada Tabel 3. Pengujian tampilan dan responsivitas (`No. 1–8`) dilaksanakan secara otomatis memakai **Google Chrome Headless** via *Chrome DevTools Protocol* (CDP) terhadap data *mock* pada `12` halaman HTML (`14` skenario) di resolusi desktop **`1440×900`** dan seluler **`375×812`**, mengamati bebasnya galat konsol JavaScript (`errors = 0`), kesesuaian lebar tata letak (`scrollWidth <= clientWidth`), keterbacaan lima grafik `Chart.js`, dan ketersediaan kontrol menu seluler. Pengujian fungsional (`No. 9–17`) dan integrasi *live* Supabase (`No. 18–20`) dilakukan secara langsung (*black-box testing*) oleh penguji untuk memverifikasi autentikasi peran, pembuatan *Acara Umum* empat jenjang, penyaringan *Absensi Sekolah* berdasarkan `target_kelas`, CRUD data siswa, ekspor CSV, persistensi tabel basis data, dan isolasi hak akses multi-tenancy.

**TABEL 3.** Rancangan Kategori dan Skenario Pengujian Aplikasi QuickPresensi (`30` Skenario)

|       No.       | Kategori Pengujian            | Cakupan Skenario (`No. Skenario`)                                                                                                                                                                            | Instrumen / Lingkungan Uji                                |    Jumlah    |
| :-------------: | :---------------------------- | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :-------------------------------------------------------- | :----------: |
|        1        | Tampilan (UI) & Responsivitas | Halaman *splash*, login/register, dashboard, 5 panel admin, proyektor/form publik, viewport `1440×900` & `375×812`, interaksi modal/drawer (`No. 1–8`)                                              | Chrome Headless CDP (data *mock*) & inspeksi interaktif |      8      |
|        2        | Pengujian Fungsional          | Login/logout, validasi negatif, registrasi admin, kegiatan *Acara Umum* & *Sekolah*, CRUD master siswa & *read-only* Super Admin, presensi dinamis, rekap & ekspor CSV, monitoring peran (`No. 9–17`) | Pengujian *black-box* langsung pada browser             |      9      |
|        3        | Integrasi Supabase            | Koneksi Auth/REST *live*, persistensi CRUD (`kegiatan`, `master_peserta`, `presensi`), isolasi RLS antar-admin, serta uji performa ulang (`No. 18–21`)                                              | Supabase Cloud *live* & rencana ukur TTFB/LCP           |      4      |
|        4        | QR Code Dinamis               | Render awal kanvas QR proyektor, rotasi 10 detik & tombol kendali, pengaturan *Host IP* Wi-Fi, pemindaian kamera ponsel, dan sinkronisasi *live feed* (`No. 22–26`)                                     | Chrome Headless CDP, layar proyektor & kamera smartphone  |      5      |
|        5        | Validasi Lokasi Haversine     | Uji unit matematis jarak Haversine, pengambilan koordinat GPS saat sesi & presensi, validasi batas radius 50 m lapangan, serta regresi *fallback* koordinat `scanner.html` (`No. 27–30`)                | Node.js unit test & skenario lapangan perangkat pengguna  |      4      |
| **Total** |                               |                                                                                                                                                                                                                |                                                           | **30** |

Khusus pengujian QR Code dinamis (`No. 22–26`) dan algoritma Haversine (`No. 27–30`), metode pengujian menggabungkan verifikasi unit matematis di **Node.js** (`No. 27`, menguji pasangan titik identik berjarak `0 m` dan pasangan uji `(-7.1706, 113.4735)` terhadap `(-7.1715, 113.4735)` dengan hasil ~`100 m`), pemeriksaan render kanvas QR via Chrome Headless CDP (`No. 22`), serta pengamatan uji lapangan penggunaan nyata oleh penguji (`No. 23–26`, `No. 28–29`). Di samping uji ulang versi terbaru, catatan audit performa terdahulu pada 1 Desember 2026 (*sebelum* pembaruan tampilan dan perbaikan autentikasi terakhir) juga didokumentasikan sebagai pembanding awal (*baseline* beban konkurensi Netlify CDN hingga `50` pengguna simultan dan simulasi komputasi klien `100`–`10.000` siswa). Untuk menyempurnakan pembuktian empiris sebelum publikasi final, beberapa item pengujian ditandai untuk dilengkapi: `*[Perlu konfirmasi: lampiran bukti tangkapan layar/log skenario No. 8–20 dan 23–26, pelaksanaan uji performa dan latensi ulang pasca-pembaruan pada No. 21, rekaman koordinat GPS/jarak saat kejadian kendala Haversine pada No. 28–29, uji regresi variabel fallback pada No. 30, serta konfirmasi rencana penambahan survei kuantitatif pengguna menggunakan instrumen SUS [6] atau ISO 25010 [5] dan uji reliabilitas Cronbach's alpha [13]]*`.

---

## III. HASIL DAN PEMBAHASAN

*[Bagian III akan disusun pada tahap berikutnya berdasarkan bukti aktual di `Checklist_Pengujian_Ulang_QuickPresensi.md` dan temuan objektif aplikasi].*

---

## IV. SIMPULAN

*[Bagian IV akan ditulis dalam satu paragraf utuh tanpa butir-butir setelah Bab II dan III selesai disusun].*

---

## Kontribusi Penulis

*[Isi sesuai format baku JuTISI setelah penentuan urutan dan peran seluruh penulis].*

## Pernyataan Perangkat AI

*[Isi sesuai pedoman JuTISI apabila perangkat AI generatif digunakan selama penyusunan naskah, disertai penegasan peninjauan dan tanggung jawab penuh atas isi publikasi].*

## Konflik Kepentingan

*[Cantumkan pernyataan baku JuTISI, misalnya apabila tidak ada konflik kepentingan].*

## Ucapan Terima Kasih

*[Opsional: cantumkan pihak atau institusi pendukung apabila relevan].*

---

## Daftar Pustaka

[1] S. Gaftandzhieva and G. Lyavova, “AttendEase: Fraud-Resistant Attendance Tracking in Higher Education Using Dynamic Tokens and Geofencing,” *(IJACSA) International Journal of Advanced Computer Science and Applications*, vol. 17, no. 9, pp. 230–242, 2026.

[2] K. Chanthinok, P. Jantarajaturapath, and K. Donsophon, “SmartCloud QR: a next-gen online attendance system leveraging QR code and cloud technology,” *International Journal of Advances in Applied Sciences (IJAAS)*, vol. 15, no. 2, pp. 594–610, Jun. 2026, doi: 10.11591/ijaas.v15.i2.pp594-610.

[3] O. A. Akinola, S. O. Olopade, and A. S. Afolabi, “Development of mobile and desktop applications for a fingerprint-based attendance management system,” *Indonesian Journal of Electrical Engineering and Computer Science (IJEECS)*, vol. 24, no. 1, pp. 570–580, Oct. 2021, doi: 10.11591/ijeecs.v24.i1.pp570-580.

[4] C. S. Keau, C. K. On, M. H. A. Hijazi, and M. M. Singh, “Smart-Hadir – Mobile Based Attendance Management System,” *International Journal of Interactive Mobile Technologies (iJIM)*, vol. 15, no. 14, pp. 4–16, 2021, doi: 10.3991/ijim.v15i14.22677.

[5] R. B. Rivera, M. B. Asis, and O. G. Bangayan, “Timekeeping and Immediate Monitoring of Employees by Consistently Advocating Time Consciousness and Honesty Using Enhanced Attendance Monitoring System (TIME CATCH Using EAMS),” *Pertanika Journal of Science & Technology*, vol. 31, no. 1, pp. 291–310, 2023, doi: 10.47836/pjst.31.1.18.

[6] I. Assurance, “Frontend Implementation of an Online QR Code-Based Attendance System,” B.Sc. Project Report, Dept. of Computer Science, Univ. of Benin, Benin City, Nigeria, Jun. 2023.

[7] H. I. Ibrahim and I. S. Talfan, “Student attendance registration system based on QR code,” B.Sc. research project, College of Science, Univ. of Diyala, Diyala, Iraq, 2021.

[8] P. J. V. Kumar, P. Madarvali, B. Mahesh, J. G. Reddy, C. Mahidhar, and D. S. Reddy, “QR Code-Based Attendance System Using Deep Learning,” in *Proc. 1st Int. Conf. on Research and Development in Information, Communication, and Computing Technologies (ICRDICCT‘25)*, vol. 2, 2025, pp. 383–388, doi: 10.5220/0013883300004919.

[9] A. Nwabuwe, B. Sanghera, T. Alade, and F. Olajide, “Fraud Mitigation in Attendance Monitoring Systems using Dynamic QR Code, Geofencing and IMEI Technologies,” *(IJACSA) International Journal of Advanced Computer Science and Applications*, vol. 14, no. 4, pp. 938–945, 2023.

[10] B. Memon, D. N. Hakro, I. Ujjan, and S. Abbasi, “A Behaviorally-Driven Software Architecture for E-Government Adoption in Pakistan,” *VFAST Transactions on Software Engineering*, vol. 13, no. 2, pp. 292–307, Jun. 2025, doi: 10.21015/vtse.v13i2.2135.

[11] M. S. Mohammed and K. A. Zidan, “Enhancing attendance tracking using animated QR codes: a case study,” *Indonesian Journal of Electrical Engineering and Computer Science*, vol. 31, no. 3, pp. 1716–1723, Sep. 2023, doi: 10.11591/ijeecs.v31.i3.pp1716-1723.

[12] S. Amoanu, B. W. Nuakoh, and S. Asiedu, “A Session-Bound Attendance Protocol with Rotating QR Codes and Uncertainty-Aware Geofencing: Implementation and Controlled Evaluation,” *(IJACSA) International Journal of Advanced Computer Science and Applications*, vol. 17, no. 10, pp. 14–30, 2026.

[13] L. H. Luisa, C. L. Miguel Ángel, and M. A. Chávez Herrera, “Design of a Web Application to Manage the Costs of the Basic Family Basket in Metropolitan Lima,” *International Journal of Engineering Trends and Technology (IJETT)*, vol. 71, no. 5, pp. 402–414, May 2023, doi: 10.14445/22315381/IJETT-V71I5P240.

[14] E. Kcomt Ponce, K. Escobedo Sanchez, and L. Andrade-Arenas, “Implementation of a Web System: Prevent Fraud Cases in Electronic Transactions,” *(IJACSA) International Journal of Advanced Computer Science and Applications*, vol. 13, no. 6, pp. 865–876, 2022.

[15] N. T. Muay, E. Sediyono, and J. Tambotoh, “Integration Waterfall and Scrum Methodology in The Development of SIMARGA Web Application,” *JURNAL RESTI (Rekayasa Sistem dan Teknologi Informasi)*, vol. 8, no. 2, pp. 223–233, Apr. 2024, doi: 10.29207/resti.v8i2.5652.

[16] J. Metrôlho, F. Ribeiro, P. Graça, A. Mourato, D. Figueiredo, and H. Vilarinho, “Aligning Software Engineering Teaching Strategies and Practices with Industrial Needs,” *Computation*, vol. 10, no. 8, art. no. 129, Jul. 2022, doi: 10.3390/computation10080129.

[17] F. M. Elsalmy, N. H. Sherief, W. M. Abdel Moez, and H. H. Ammar, “Agile Gamification Risk Management Process: A Comprehensive Process for Identifying and Assessing Gamification Risks,” *Computers*, vol. 14, no. 2, art. no. 76, Feb. 2025, doi: 10.3390/computers14020076.

[18] R. Perez-Siguas, H. Matta-Solis, and E. Matta-Solis, “Design of a Mobile Application to Improve the Treatment of Patients with Heart Problems using Pulse Sensors with Arduino,” *International Journal of Emerging Technology and Advanced Engineering (IJETAE)*, vol. 12, no. 3, pp. 9–18, Mar. 2022, doi: 10.46338/ijetae0322_02.

[19] T. Žužek, J. Kušar, L. Rihar, and T. Berlec, “Agile-Concurrent hybrid: A framework for concurrent product development using Scrum,” *Concurrent Engineering: Research and Applications*, vol. 28, no. 4, pp. 255–264, 2020, doi: 10.1177/1063293X20958541.

[20] A. L. Baxter *et al.*, “Collaborative experience between scientific software projects using Agile Scrum development,” *Software: Practice and Experience*, vol. 52, no. 10, pp. 2077–2096, 2022, doi: 10.1002/spe.3120.

[21] H. Liang *et al.*, “Development and clinical application of an Intelligent Operating Room Scheduling System,” *Frontiers in Medicine*, vol. 13, art. no. 1848933, Jul. 2026, doi: 10.3389/fmed.2026.1848933.

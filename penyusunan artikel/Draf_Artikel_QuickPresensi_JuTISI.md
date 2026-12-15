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

Berdasarkan kesenjangan tersebut, penelitian ini mengembangkan **QuickPresensi**, sebuah sistem presensi digital berbasis web tanpa kewajiban instalasi aplikasi seluler bagi peserta yang dirancang melalui pendekatan pengembangan iteratif yang mengadopsi tahapan **Agile Scrum** serta mengintegrasikan proyektor **QR Code dinamis** dan **algoritma Haversine** dengan layanan basis data *cloud* **Supabase**. Secara spesifik, penelitian ini bertujuan untuk: (1) merancang dan mengimplementasikan portal web presensi multi-mode yang responsif untuk melayani *Acara Umum* (dengan formulir dinamis empat kategori jenjang: `Kuliah`, `SMK/MA`, `MTs`, dan `Guru`) serta *Absensi Sekolah* (dengan penyaringan peserta otomatis berdasarkan `target_kelas`, pengelolaan status manual `Hadir`, `Sakit`, `Izin`, dan `Alpa`, serta ekspor laporan CSV); (2) menerapkan modul layar proyektor QR Code dinamis yang berfungsi mengubah token secara otomatis setiap 10 detik dilengkapi kontrol jeda dan kunci sesi serta pembaruan daftar hadir waktu nyata; dan (3) mengevaluasi implementasi QR Code dinamis, perhitungan jarak algoritma Haversine radius 50 meter beserta kendala validasi lokasi aktual yang muncul dalam pemakaian nyata, serta keterverifikasian antarmuka dan fungsionalitas sistem secara objektif berdasarkan bukti uji.

Kontribusi utama penelitian ini terletak pada empat aspek yang teramati langsung dari hasil implementasi dan audit sistem. Pertama, QuickPresensi menghadirkan arsitektur web *zero-install* bermodel multi-tenancy pada satu platform yang menyatukan pengelolaan acara terbuka lintas jenjang dan absensi kelas sekolah tertutup, dilengkapi verifikasi tampilan bebas galat konsol dan bebas luapan horizontal pada 12 halaman antarmuka HTML di ukuran layar desktop (`1440×900`) maupun seluler (`375×812`). Kedua, mekanisme layar proyektor QR Code dinamis menyediakan rotasi token visual berinterval 10 detik yang lebih rapat dibandingkan siklus 20–60 detik pada beberapa studi terdahulu [4], [9], [12], sekaligus mengidentifikasi secara transparan aspek penguatan verifikasi token sisi server yang masih diperlukan pada pengembangan lanjutan. Ketiga, penelitian ini mendokumentasikan secara jujur perilaku aktual algoritma Haversine radius 50 meter yang masih digunakan dalam sistem beserta kendala validasi lokasi yang terkadang memblokir pemindaian di sekitar lokasi penyelenggara, sehingga memberikan konfirmasi praktis atas temuan *GPS drift* dan sensitivitas akurasi dalam ruangan pada literatur [1], [12]. Keempat, penelitian ini menyajikan inventarisasi pustaka mutakhir serta kerangka evaluasi berbasis bukti yang memisahkan fitur terverifikasi perangkat uji, hasil konfirmasi pengguna, kegagalan yang teridentifikasi, dan agenda pengujian lanjutan sebelum penyempurnaan sistem berikutnya.

---

## II. METODE PENELITIAN

### *A. Rancangan Penelitian dan Tahapan Agile Scrum*

Penelitian ini memfokuskan seluruh perancangan, implementasi, dan pengujian pada aplikasi web **`quickpresensi-web`** yang dibangun menggunakan **HTML5, CSS, JavaScript, dan Supabase**. Pengembangan dilakukan secara mandiri oleh pengembang tunggal menggunakan **pendekatan iteratif yang mengadopsi tahapan Scrum**—mencakup penyusunan daftar kebutuhan fitur bertahap (*backlog* fungsional), implementasi modul secara inkremental per siklus pengembangan, pengujian langsung terhadap setiap pembaruan, serta evaluasi untuk perbaikan pada siklus berikutnya [13]–[16]. Karena dikerjakan secara individual tanpa pembagian peran tim formal maupun rapat seremonial berulang, alur kerja difokuskan pada siklus iterasi mandiri yang adaptif terhadap umpan balik penggunaan nyata, dengan fondasi skema basis data dan antarmuka inti dibangun terstruktur terlebih dahulu sebelum ekspansi fitur lanjutan sebagaimana prinsip integratif pada [15] dan pertimbangan kemudahan adopsi layanan digital pada [10].

Berdasarkan artefak kode sumber `quickpresensi-web` beserta catatan pembaruan berkas hingga Desember 2026, proses pengembangan aktual terstruktur dalam tiga tahap iterasi implementasi sebagaimana dirangkum pada Tabel 1. Tahap pertama berfokus pada pembangunan portal web statis inti, skema PostgreSQL pada **Supabase Cloud** disertai kebijakan *Row-Level Security* (RLS) *multi-tenancy*, autentikasi akun dengan pemicu auto-konfirmasi surel, *mock fallback* lokal, proyektor QR Code dinamis 10 detik, pemindai kamera, dan fungsi perhitungan jarak **algoritma Haversine** radius `50 m`. Tahap kedua berfokus pada penambahan alur presensi publik cepat (`absen.html`), dukungan dua mode presensi (*Acara Umum* empat jenjang serta *Absensi Sekolah* berfilter `target_kelas`), pemisahan rekapitulasi seminar dan sekolah beserta ekspor CSV, pembatasan pantau *read-only* Super Admin, serta penonaktifan blokir GPS pada alur form klien guna mengatasi kendala validasi lokasi pengguna. Tahap ketiga berfokus pada perancangan ulang seluruh `12` halaman antarmuka HTML ke tampilan minimalis *Campus Portal* tanpa mengubah logika inti, diikuti penyusunan serta pelaksanaan uji ulang (`Checklist_Pengujian_Ulang_QuickPresensi.md`).

**TABEL 1.** Pemetaan Tahapan Pengembangan Nyata dan Kesesuaian Berkas pada `quickpresensi-web`

| Tahap Pengembangan *(Berbasis Bukti Kode)* | Fitur yang Dikembangkan | Artefak & Berkas Terverifikasi pada `quickpresensi-web` |
| :--- | :--- | :--- |
| Tahap 1 — Fondasi Web Statis, Skema Supabase, & Modul Inti | Antarmuka portal web awal, autentikasi 3 peran (`superadmin`/`super_admin`, `admin`, `peserta`), skema PostgreSQL + RLS & auto-konfirmasi surel, proyektor QR dinamis 10 detik, kamera *scanner*, serta modul Haversine `50 m` | `supabase_schema.sql`, `js/config.js`, `js/supabase-client.js`, `js/auth.js`, `js/geo.js`, `js/presensi.js`, `dashboard.js`, `kegiatan.js`, `layar-qr.html`, `scanner.html` |
| Tahap 2 — Fitur Multi-Mode, Form Publik, & Penyesuaian GPS (Nov–Des 2026) | Form publik `absen.html` mode *Acara Umum* 4 jenjang (`data_tambahan` JSONB) & *Absensi Sekolah* (`target_kelas`), pemisahan rekap seminar vs sekolah + CSV, *read-only* Super Admin, monitoring pengguna, serta penonaktifan blokir GPS klien | `absen.html`, `absen.js`, `kegiatan.js`, `rekap.js`, `data-siswa.js` (root), `monitoring-pengguna.html`, `superadmin.html`, `js/geo.js`, `js/presensi.js` |
| Tahap 3 — *Redesign Campus Portal* & Pengujian Ulang (Des 2026) | Pembaruan tampilan minimalis seluruh 12 halaman HTML tanpa mengubah logika bisnis, verifikasi responsivitas Chrome Headless CDP, pengujian langsung oleh penguji, dan uji unit matematis Haversine | `css/custom-theme.css`, `js/admin-layout.js`, seluruh 12 halaman HTML *Campus Portal*, serta `Checklist_Pengujian_Ulang_QuickPresensi.md` |

`*[Perlu konfirmasi: rentang tanggal pelaksanaan spesifik dan durasi waktu masing-masing tahap pengembangan quickpresensi-web pada Tabel 1 apabila hendak dicantumkan ke dalam jadwal penelitian]*`.

### *B. Arsitektur Sistem dan Teknologi yang Digunakan*

Berdasarkan pemeriksaan langsung terhadap direktori **`quickpresensi-web`**, sistem dirancang menggunakan arsitektur aplikasi web tiga lapis (*presentation*, *application logic*, dan *data persistence*) sebagaimana prinsip perancangan sistem web modern [10], [14]. Alur konseptual arsitektur tiga lapis beserta alur operasional *multi-mode* pada `quickpresensi-web` diilustrasikan pada Gambar 1.

Pada lapisan presentasi, antarmuka pengguna dibangun menggunakan **HTML5**, **Tailwind CSS** (melalui `cdn.tailwindcss.com` dan `css/custom-theme.css`), **JavaScript (ES6+)**, serta tipografi **Inter** untuk `12` halaman utama: `index.html`, `login.html`, `register.html`, `dashboard.html`, `kegiatan.html`, `data-siswa.html`, `monitoring-pengguna.html`, `rekap.html`, `superadmin.html`, `layar-qr.html`, `absen.html`, dan `scanner.html` *(ditambah satu berkas arsip `kegiatan_replayed.html`)*. Visualisasi lima grafik analitik pada `dashboard.html` memakai **Chart.js**, pemilih tanggal pada `kegiatan.html` menggunakan **Flatpickr** lokalisasi bahasa Indonesia (`d-m-Y`), pembangkitan matriks QR proyektor pada `layar-qr.html` menggunakan **`qrcodejs` v1.0.0**, serta pemindaian kamera peramban pada `scanner.html` memanfaatkan pustaka **`html5-qrcode`**. Pada lapisan logika aplikasi klien, halaman HTML utama memuat skrip aktif di direktori *root* (`dashboard.js`, `kegiatan.js`, `data-siswa.js`, `absen.js`, dan `rekap.js`) bersama modul inti di direktori `js/` (`js/config.js`, `js/supabase-client.js`, `js/auth.js`, `js/admin-layout.js`, `js/geo.js`, dan `js/presensi.js`), sedangkan `monitoring-pengguna.html` dan `superadmin.html` menjalankan logika manajemen status, peran pengguna, serta ringkasan eksekutif melalui skrip *inline*. *(Audit kode sumber turut mencatat adanya salinan skrip lama di folder `js/`—seperti `js/data-siswa.js` yang belum memuat pembatasan `applyRolePermissions` Super Admin sebagaimana berkas aktif `data-siswa.js` di direktori root).*

Pada lapisan data, autentikasi, dan penyajian web, berkas statis `quickpresensi-web` di-*hosting* melalui **Netlify** (`presensicepatkilat.netlify.app`) dan terhubung langsung ke layanan **Supabase Cloud** (`@supabase/supabase-js` v2 pada proyek `byrhyqfvuwinwydhyywq.supabase.co`). Skema PostgreSQL pada `supabase_schema.sql` mencakup tabel `profiles` (terhubung ke `auth.users`), `kegiatan`, `mahasiswa`, `presensi` (dilengkapi kendala keunikan `unique_kegiatan_nim` pada pasangan `id_kegiatan` dan `nim`), dan `user_activities`, yang beroperasi bersama tabel `master_peserta` serta kolom ekstensi dinamis (`tipe_presensi`, `jenjang`, `target_kelas`, `data_tambahan`, `status_kehadiran`). Keamanan akses dan isolasi data *multi-tenancy* ditegakkan memakai kebijakan *Row-Level Security* (RLS) serta pemicu basis data (`handle_new_user()` untuk penetapan peran awal dan `tr_auto_confirm_user` untuk konfirmasi otomatis surel akun baru), sehingga panitia kegiatan hanya mengelola sesi miliknya (`id_panitia = auth.uid()`), sedangkan rantai prioritas otorisasi pada `js/auth.js` (`CONFIG.SUPERADMIN_EMAILS`, `profiles.role`, dan `user_metadata.role`) mengamankan akses tingkat Super Admin. Sistem juga melayani dua alur operasional utama pada `absen.js` dan `rekap.js`: mode **Acara Umum (`Terbuka`)** dengan formulir dinamis empat `jenjang` (`Kuliah`, `SMK/MA`, `MTs`, dan `Guru`) yang menyimpan atribut spesifik ke kolom JSONB `data_tambahan`, serta mode **Absensi Sekolah (`Tertutup`)** yang menyaring daftar siswa dari `master_peserta` berdasarkan `target_kelas` (kolom `kelas_kelompok`/`kelas`), menonaktifkan opsi siswa yang sudah tercatat hadir, mendukung pembaruan status manual (`Hadir`, `Sakit`, `Izin`, `Alpa`), serta menyediakan ekspor berkas CSV berformat UTF-8 BOM. Ringkasan spesifikasi teknologi aktual `quickpresensi-web` disajikan pada Tabel 2.

*Gambar 1. Arsitektur tiga lapis dan alur operasional dual-mode (Acara Umum dan Absensi Sekolah) pada aplikasi `quickpresensi-web` berbasis HTML, CSS, JavaScript, dan Supabase Cloud. [Catatan persiapan naskah: siapkan diagram blok arsitektur beresolusi minimal 300 dpi dengan warna solid tanpa gradasi sesuai pedoman JuTISI].*

**TABEL 2.** Spesifikasi Teknologi Aktual pada Aplikasi `quickpresensi-web`

| Lapisan Sistem | Teknologi dan Komponen Terverifikasi | Peran / Berkas Utama |
| :--- | :--- | :--- |
| Lapisan Presentasi (*Client UI*) | HTML5, Tailwind CSS (CDN), `css/custom-theme.css`, Tipografi Inter | 12 halaman HTML utama gaya minimalis *Campus Portal* (desktop & mobile) |
| Visualisasi, Input, & Kamera | Chart.js, Flatpickr (`d-m-Y`), `qrcodejs@1.0.0`, `html5-qrcode` | 5 grafik analitik (`dashboard.html`), penjadwal (`kegiatan.html`), proyektor QR (`layar-qr.html`), kamera (`scanner.html`) |
| Lapisan Logika Aplikasi Klien | JavaScript ES6+ (skrip *root*, modul `js/`, dan skrip *inline*) | `dashboard.js`, `kegiatan.js`, `data-siswa.js`, `absen.js`, `rekap.js`, `js/auth.js`, `js/presensi.js`, `js/geo.js`, `monitoring-pengguna.html`, `superadmin.html` |
| Lapisan Data, Auth, & *Realtime* | Supabase Cloud (`@supabase/supabase-js` v2, PostgreSQL, Auth, RLS, Triggers, Realtime `postgres_changes`) | Tabel `profiles`, `kegiatan`, `mahasiswa`, `presensi`, `user_activities`, `master_peserta`; isolasi `id_panitia` dan siaran hadir langsung |
| *Hosting* & Instrumen Pengujian | Netlify CDN, Chrome Headless (CDP), Node.js | Hosting statis produksi (`presensicepatkilat.netlify.app`), uji responsivitas UI, dan uji unit `GeoModule.calculateHaversine` |

### *C. Implementasi QR Code Dinamis dan Algoritma Haversine*

Mekanisme pengelolaan sesi presensi pada `quickpresensi-web` mengintegrasikan penayangan **QR Code dinamis** di sisi proyektor panitia dan modul perhitungan jarak **algoritma Haversine** di sisi klien, sebagaimana alur kerjanya digambarkan pada Gambar 2.

1. *Implementasi QR Code Dinamis (Rotasi 10 Detik):* Ketika sesi dibuat melalui `kegiatan.js`, sistem membangkitkan token awal berformat `'SEC-' + ...` beserta nilai `totp_secret` dan menandai atribut `is_dinamis: true`. Pada halaman proyektor `layar-qr.html`, kanvas QR dirender berukuran persegi `300×300` piksel dengan tingkat koreksi kesalahan `QRCode.CorrectLevel.M` (`colorDark: "#0f172a"`, `colorLight: "#FFFFFF"`) disertai pewaktu mundur `secondsLeft = 10` detik. Penjadwal interval (`setInterval` tiap `1000 ms`) secara otomatis membangkitkan token acak baru `'SEC-' + Math.random().toString(36).substring(2, 8).toUpperCase()` setiap `10` detik, menyegarkan tampilan kanvas QR via `qrcodeObj.makeCode(...)`, memperbarui teks token `#qrTokenCode`, serta menggerakkan bilah indikator hitung mundur (`countdownBar`). Halaman ini menyediakan kontrol **Jeda QR / Lanjut QR** untuk menahan rotasi sementara, **Kunci Sesi** untuk menutup sesi menjadi berstatus `SESI TERKUNCI`, pengaturan alamat IP jaringan lokal `QP_HOST_OVERRIDE` untuk akses ponsel melalui Wi-Fi lokal, serta langganan **Supabase Realtime** (`postgres_changes` pada tabel `presensi`) untuk memperbarui `#liveCheckinTicker` dan penghitung hadir `#liveTotalText`. Dalam hal format *payload*, `layar-qr.html` menyematkan tautan `absen.html?id=<id_kegiatan>` agar peserta yang memindai melalui kamera ponsel langsung diarahkan ke formulir presensi cepat tanpa login sambil melihat token 10 detik pada layar proyektor; selain itu, halaman `scanner.html` menyediakan pemindai kamera `Html5Qrcode` (`fps: 12`, `qrbox: 240`) dan formulir NIM manual yang terhubung ke `PresensiModule.submitPresensi()` (`js/presensi.js`) dengan dukungan ekstraksi parameter kueri `token=` maupun `kegiatan_id=`/`id=`. Secara transparan dicatat bahwa mekanisme penyimpanan *nonce* terpakai serta penolakan token kedaluwarsa secara kriptografis di sisi server sebagaimana protokol [12] belum diterapkan dalam `quickpresensi-web`.

2. *Implementasi Algoritma Haversine dan Toleransi Waktu:* Perhitungan jarak permukaan bumi antara koordinat peserta $(\phi_1, \lambda_1)$ dan titik pusat kegiatan $(\phi_2, \lambda_2)$ diimplementasikan pada fungsi `GeoModule.calculateHaversine(lat1, lon1, lat2, lon2)` di `js/geo.js` menggunakan formula **Haversine** sebagaimana Persamaan (1)–(3) merujuk [1] dan [12], dengan jari-jari rata-rata bumi $R_E = 6.371.000\text{ meter}$, hasil dibulatkan ke satuan meter terdekat (`Math.round(R * c)`), titik koordinat acuan **`KAMPUS_LAT = -7.1706`** dan **`KAMPUS_LON = 113.4735`**, serta ambang batas radius **`MAX_RADIUS_METER = 50` meter** pada `js/config.js`.

$$
\Delta\phi = (\phi_2 - \phi_1)\frac{\pi}{180}, \qquad \Delta\lambda = (\lambda_2 - \lambda_1)\frac{\pi}{180} \tag{1}
$$

$$
a = \sin^2\left(\frac{\Delta\phi}{2}\right) + \cos\left(\phi_1\frac{\pi}{180}\right)\cos\left(\phi_2\frac{\pi}{180}\right)\sin^2\left(\frac{\Delta\lambda}{2}\right) \tag{2}
$$

$$
c = 2\,\text{atan2}\left(\sqrt{a},\sqrt{1-a}\right), \qquad d = R_E \cdot c \tag{3}
$$

Pada kondisi basis kode `quickpresensi-web` terkini, fungsi `GeoModule.calculateHaversine` tetap tersimpan pada `js/geo.js` beserta konstanta `MAX_RADIUS_METER = 50` di `js/config.js`, namun mekanisme pengumpulan lokasi GPS di jalur formulir klien (`GeoModule.requestUserLocation` pada `js/geo.js`, fungsi `requestLocationAccess` pada `scanner.html`, alur simpan `absen.js`, dan `js/presensi.js`) dinonaktifkan (`jarakMeter = 0`, `latitude: null`, `longitude: null`) setelah adanya penyesuaian terhadap kendala akurasi dan pemblokiran presensi di dalam ruangan. Audit statis pada `js/presensi.js` baris 109–110 juga mencatat adanya referensi *fallback* `: targetLat` dan `: targetLon` saat koordinat bernilai `null` yang belum didefinisikan di dalam fungsi `submitPresensi`. Ketika pencatatan presensi dikirimkan, `absen.js` dan `js/presensi.js` memeriksa keunikan pasangan `(id_kegiatan, nim)` untuk mencegah duplikasi kehadiran serta menetapkan status `hadir` (tepat waktu) atau `terlambat` menggunakan batas toleransi **15 menit** dari `waktu_mulai`.

*Gambar 2. Diagram alir mekanisme proyektor QR Code dinamis (rotasi 10 detik) dan modul perhitungan jarak algoritma Haversine pada aplikasi `quickpresensi-web`. [Catatan persiapan naskah: siapkan diagram alir beresolusi minimal 300 dpi dengan warna solid tanpa gradasi sesuai pedoman JuTISI].*

### *D. Metode Pengujian Aplikasi*

Pengujian `quickpresensi-web` disusun untuk memverifikasi kelayakan antarmuka *Campus Portal*, ketepatan seluruh fungsi pengguna, integrasi basis data Supabase *live*, rotasi QR Code dinamis, serta modul algoritma Haversine melalui `30` skenario uji bertingkat yang tercantum pada Tabel 3. Klasifikasi hasil pada seluruh skenario menerapkan pemisahan bukti secara ketat ke dalam empat status: **Lulus** (didukung artefak eksekusi alat uji atau konfirmasi langsung penguji), **Gagal** (ditemukan kendala teramati pada penggunaan nyata), **Perlu Konfirmasi** (belum dilengkapi artefak tangkapan layar, log, atau rekaman koordinat), dan **Belum Diuji** (belum dieksekusi pada versi `quickpresensi-web` terbaru).

Pengujian tampilan dan responsivitas (`No. 1–8`) dilaksanakan secara otomatis menggunakan **Google Chrome Headless** via *Chrome DevTools Protocol* (CDP) terhadap data *mock* pada seluruh `12` halaman HTML (`14` skenario tampilan, termasuk variasi mode Sekolah dan Kuliah/Seminar pada `absen.html` dan `rekap.html`) pada resolusi desktop **`1440×900`** dan seluler **`375×812`**. Kriteria pemeriksaan meliputi bebasnya galat konsol JavaScript (`errors`), tidak munculnya luapan horizontal (`scrollWidth <= clientWidth`), keterbacaan lima elemen kanvas `Chart.js` di `dashboard.html`, serta ketersediaan kontrol *drawer* menu seluler (`mobileMenuBtn`). Pengujian fungsional (`No. 9–17`) dan integrasi Supabase *live* (`No. 18–20`) dilakukan melalui *black-box testing* langsung oleh penguji di peramban untuk memverifikasi autentikasi peran, validasi negatif, pembuatan kegiatan *Acara Umum* empat jenjang, penyaringan `target_kelas` *Absensi Sekolah*, operasi CRUD siswa dan mode *read-only* Super Admin, ekspor CSV, persistensi tabel PostgreSQL, serta isolasi hak akses *multi-tenancy* RLS antar-admin.

**TABEL 3.** Rancangan Kategori dan Skenario Pengujian Aplikasi `quickpresensi-web` (`30` Skenario)

|       No.       | Kategori Pengujian            | Cakupan Skenario (`No. Skenario`)                                                                                                                                                                            | Instrumen / Lingkungan Uji                                |    Jumlah    |
| :-------------: | :---------------------------- | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :-------------------------------------------------------- | :----------: |
|        1        | Tampilan (UI) & Responsivitas | Halaman *splash*, login/register, dashboard, 5 panel admin, proyektor/form publik, viewport `1440×900` & `375×812`, interaksi modal/drawer (`No. 1–8`)                                              | Chrome Headless CDP (data *mock*) & inspeksi interaktif |      8      |
|        2        | Pengujian Fungsional          | Login/logout, validasi negatif, registrasi admin, kegiatan *Acara Umum* & *Sekolah*, CRUD master siswa & *read-only* Super Admin, presensi dinamis, rekap & ekspor CSV, monitoring peran (`No. 9–17`) | Pengujian *black-box* langsung pada browser             |      9      |
|        3        | Integrasi Supabase            | Koneksi Auth/REST *live*, persistensi CRUD (`kegiatan`, `master_peserta`, `presensi`), isolasi RLS antar-admin, serta uji performa ulang (`No. 18–21`)                                              | Supabase Cloud *live* & rencana ukur TTFB/LCP           |      4      |
|        4        | QR Code Dinamis               | Render awal kanvas QR proyektor, rotasi 10 detik & tombol kendali, pengaturan *Host IP* Wi-Fi, pemindaian kamera ponsel, dan sinkronisasi *live feed* (`No. 22–26`)                                     | Chrome Headless CDP, layar proyektor & kamera smartphone  |      5      |
|        5        | Validasi Lokasi Haversine     | Uji unit matematis jarak Haversine, pengambilan koordinat GPS saat sesi & presensi, validasi batas radius `50 m` lapangan, serta regresi *fallback* koordinat `scanner.html` (`No. 27–30`)                | Node.js unit test & skenario lapangan perangkat pengguna  |      4      |
| **Total** |                               |                                                                                                                                                                                                                |                                                           | **30** |

Untuk evaluasi kinerja dan keandalan respons sistem, skenario `No. 21` merujuk catatan audit performa terdahulu tertanggal `1` Desember `2026` (*sebelum* pembaruan antarmuka *Campus Portal* dan perbaikan autentikasi terakhir) sebagai *baseline* infrastruktur `quickpresensi-web`, yang mencakup pengukuran latensi aset statis serta uji beban konkurensi Netlify CDN hingga `50` pengguna simultan (`C = 10, 25, 50`) pada `/absen.html`, pengukuran *Core Web Vitals* (`TTFB`, `FCP`, `LCP`, `CLS`, `TBT`) via Chrome Headless, serta simulasi komputasi JavaScript klien untuk agregasi `dashboard.js`, penggabungan rekap dan ekspor CSV `rekap.js`, dan penyaringan kelas `absen.js` pada skala `100` hingga `10.000` entri siswa. Sementara itu, pengujian QR Code dinamis (`No. 22–26`) dan algoritma Haversine (`No. 27–30`) memadukan pemeriksaan render kanvas QR melalui Chrome Headless CDP (`No. 22`), uji unit fungsi `GeoModule.calculateHaversine` di **Node.js** (`No. 27`, mengevaluasi pasangan titik identik dan pasangan kalibrasi `(-7.1706, 113.4735)` terhadap `(-7.1715, 113.4735)` dengan ekspektasi jarak ~`100 m`), pengamatan rotasi 10 detik serta pemindaian perangkat seluler (`No. 23–26`), pengujian perilaku validasi radius `50 m` di lapangan (`No. 28–29`), serta rencana uji regresi *fallback* koordinat pada `scanner.html` dan `js/presensi.js` (`No. 30`). Item pengujian yang masih memerlukan kelengkapan dokumentasi dicatat sebagai kebutuhan konfirmasi: `*[Perlu konfirmasi: lampiran tangkapan layar/log untuk skenario No. 8–20 dan 23–26, eksekusi uji performa ulang pasca-pembaruan antarmuka pada No. 21, catatan koordinat GPS serta jarak terukur saat kejadian kendala validasi Haversine di lapangan pada No. 28–29, hasil uji regresi variabel targetLat/targetLon pada No. 30, dan konfirmasi rencana survei kuantitatif pengguna memakai instrumen SUS [6] atau ISO 25010 [5] serta uji reliabilitas Cronbach's alpha [13]]*`.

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

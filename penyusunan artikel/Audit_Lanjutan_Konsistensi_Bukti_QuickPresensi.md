# Audit Lanjutan Konsistensi Kode, Riwayat Git, Identitas Perangkat AI, dan Bukti Pengujian Artikel QuickPresensi

Dokumen ini disusun sebagai laporan audit independen tanpa mengubah naskah utama ([Draf_Artikel_QuickPresensi_JuTISI.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Draf_Artikel_QuickPresensi_JuTISI.md), [Draf_Artikel_QuickPresensi_JuTISI.docx](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Draf_Artikel_QuickPresensi_JuTISI.docx), [Revisi_Artikel_QuickPresensi_JuTISI.docx](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Revisi_Artikel_QuickPresensi_JuTISI.docx), maupun [Revisi_Artikel_QuickPresensi_JuTISI_v2.docx](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Revisi_Artikel_QuickPresensi_JuTISI_v2.docx)) serta tanpa mengubah kode aplikasi. Seluruh temuan didasarkan secara langsung pada pemeriksaan riwayat Git repositori `D:\Resensi Qr qode`, berkas kode sumber [quickpresensi-web](file:///D:/Resensi%20Qr%20qode/quickpresensi-web), arsip komit terdahulu, manifes aplikasi lokal, transkrip log percakapan, direktori artefak pengujian, dan [Checklist_Pengujian_Ulang_QuickPresensi.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Checklist_Pengujian_Ulang_QuickPresensi.md).

---

## 1. Audit Riwayat Git dan Kode Sumber: Tanggal serta Versi Aplikasi Saat Kegagalan GPS Radius 50 m (`No. 29`)

Pemeriksaan `git log` pada `D:\Resensi Qr qode`, stempel waktu berkas disk, serta kronologi transkrip menghasilkan temuan berikut:

| Tahap / Tanggal (WIB) | Komit / Sumber Bukti | Kondisi Modul Haversine & GPS yang Teramati |
|---|---|---|
| **3–7 Nov 2026** | `8a07f45` (3 Nov 11:13) s.d. `372351f` (7 Nov 23:17) — *Implementasi Laravel `quickpresensi`* | `PresensiController.php` menjalankan validasi server aktif `$this->calculateHaversine($kampusLat, $kampusLon, $userLat, $userLon)` memakai titik acuan `(-7.1706, 113.4735)` dan `$maxRadius = 50` meter, lalu menolak presensi non-admin bila `$jarakMeter > 50` (*`'Presensi Ditolak! Anda berada di luar radius kampus'`*). Folder `quickpresensi` dihapus pada komit `facd068` (`15 Des 2026 12:05 WIB`). |
| **15 Nov 2026 (08:30 WIB)** | Transkrip `L4838–L4840` — *Migrasi awal `quickpresensi-web`* | Pengguna melaporkan jarak geofencing pada `absen.html`/`absen.js` kadang melompat belasan kilometer karena lokasi BTS pada browser. |
| **17 Nov 2026 (03:41–05:06 WIB)** | Transkrip `L6840` (`03:41`), `L6919–L7020` (`04:41–04:57`) & stempel waktu disk `05:06:22 WIB` | Pengguna meminta penghapusan/penonaktifan pengambilan GPS pada aplikasi. Berkas [js/geo.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/js/geo.js) dan [js/presensi.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/js/presensi.js) pada disk bertanggal `17 Nov 2026 05:06:22 WIB` sudah menonaktifkan GPS klien (`requestUserLocation` mengembalikan `null`, `jarakMeter = 0`). |
| **12 Des 2026 (21:38 WIB)** | Komit `abc0e76` — *Initial commit: QuickPresensi web application* | Pada komit awal `quickpresensi-web` yang masuk Git, [absen.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/absen.js) (`jarak_meter: 0, latitude: null, longitude: null`), [js/presensi.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/js/presensi.js) (`// 4. GPS / Geofencing dinonaktifkan`), dan [js/geo.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/js/geo.js) **sudah dalam kondisi GPS nonaktif**. |
| **13 Des 2026 (12:32–22:05 WIB)** | Komit `956e546` (`12:32`), `15aa812` (`13:10`), `852d821` (`22:05`) & Transkrip `L8017` (`21:04`), `L8117` (`21:50`) | Komit `15aa812` dan `852d821` mempertahankan GPS klien dalam kondisi **nonaktif**. Namun pada pukul `21:04 WIB` (`L8017`), pengguna menyatakan *"untuk ps nya ini kadang meskipun menyeken di deket laptop, kadang terblokir gitu"* dan pada `21:50 WIB` (`L8117`) menyatakan *"Haversine masih digunakan, tetapi terkadang mengalami kendala validasi lokasi"*. |

**Simpulan Audit Temuan 1:**
- **Terverifikasi di kode & Git:** Pada seluruh riwayat Git `quickpresensi-web` (`abc0e76` tanggal `12 Des 2026` hingga `facd068` tanggal `15 Des 2026`) dan berkas disk sejak `17 Nov 2026 05:06 WIB`, kode klien tidak lagi menjalankan pemblokiran radius `50 m`. Pemblokiran radius `50 m` secara terprogram hanya terverifikasi pada fase Laravel `quickpresensi` (`3–7 Nov 2026`) atau pada versi `quickpresensi-web` sebelum penonaktifan GPS klien (`< 17 Nov 2026`).
- **Perlu Konfirmasi Penulis:** Laporan kendala lapangan pada `13 Des 2026 21:04 WIB` tidak disertai tanggal/jam kejadian spesifik, URL/*build* aplikasi yang sedang diakses saat kejadian (apakah *deploy* Netlify lama sebelum `17 Nov 2026`, aplikasi Laravel terdahulu, atau pesan error lain saat memakai `scanner.html`), maupun log koordinat/jarak terukur.

---

## 2. Audit Identitas Versi Gemini dan Model Antigravity

Pemeriksaan langsung pada sistem lokal dan log percakapan (`transcript.jsonl`) menemukan fakta berikut:

1. **Aplikasi Antigravity IDE (`Terverifikasi pada Berkas Manifes Lokal`):**
   - Berkas `%LOCALAPPDATA%\Programs\Antigravity IDE\resources\app\package.json` mencantumkan nama **`Antigravity IDE`**, versi **`1.107.0`**, dan penerbit **`Google`**.
2. **Pengenal Model Internal di dalam Sesi Antigravity (`Terverifikasi pada Log Transkrip Lokal`):**
   - Berkas `transcript.jsonl` (`8.935` baris, `31 Okt 2026`–`17 Des 2026`) mencatat dua string pada atribut `"model"` selama percakapan berlangsung:
     - **`gemini-3.8-flash-medium`** (`1.493` entri langkah model)
     - **`gemini-4-hydrogen-high`** (`432` entri langkah model)
3. **Perangkat AI Eksternal (`ChatGPT GPT-6` dan `Gemini` dari Google di Luar Antigravity):**
   - Penggunaan ChatGPT (`GPT-6`) dan antarmuka web Google Gemini di luar IDE tidak terekam oleh log lokal Antigravity; keduanya berasal semata dari keterangan penulis.
   - **Simpulan Audit Temuan 2:** Versi `Antigravity IDE` (`1.107.0`) dan pengenal model internal pada log sesi (`gemini-3.8-flash-medium` dan `gemini-4-hydrogen-high`) dapat diketahui dari sistem lokal. Sebaliknya, **nomor versi layanan Google Gemini eksternal** tidak dapat dipastikan dari log (`PERLU KONFIRMASI PENULIS`), dan penulis juga perlu mengonfirmasi apakah pengenal model internal di Antigravity hendak dicantumkan apa adanya atau cukup menyebut `Antigravity IDE (v1.107.0)`.

---

## 3. Audit Ketersediaan Bukti Pengujian `No. 8–20` dan `No. 24–26`

Pemeriksaan direktori artefak, `.user_uploaded`, serta skrip di `scratch/` (`verify_all_pages.js`, `verify_responsive_audit.js`, `verify_dashboard_*.js`, `verify_web.js`) menunjukkan:

1. **Bukti Otomatis yang Benar-Benar Tersedia (`No. 1–7, 22, 27`):**
   - Tangkapan layar `verify_login.png`, `verify_register.png`, `verify_superadmin.png`, `verify_kegiatan.png`, `verify_data_siswa.png`, `verify_monitoring.png`, `verify_rekap_sekolah.png`, `verify_rekap_seminar.png`, `verify_layar_qr.png`, `verify_absen_sekolah.png`, `verify_absen_kuliah.png`, `verify_scanner.png` (`13 Des 2026 13:01 WIB`) dan `dashboard_redesign_*.png` (`13 Des 2026 12:19–12:25 WIB`) berasal dari skrip Chrome Headless CDP terhadap data *mock* (`MOCK_DB`), yang memvalidasi `No. 1–7` dan `No. 22`, ditambah eksekusi Node.js pada [js/geo.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/js/geo.js) untuk `No. 27`.
2. **Skenario `No. 8` (Interaksi Komponen UI):**
   - Tidak ditemukan tangkapan layar saat `#modalKegiatan` terbuka, *drawer* seluler terbuka, dropdown profil terbuka, maupun catatan perilaku tiap komponen pada versi *redesign* `13 Des 2026`. **Status: `PERLU KONFIRMASI PENULIS`.**
3. **Skenario `No. 9–20` (Fungsional & Integrasi Supabase Live):**
   - Pada transkrip `L7993` (`13 Des 2026 20:57 WIB`) dan `L8007` (`13 Des 2026 21:02 WIB`), penguji mengonfirmasi keberhasilan `No. 9` (setelah sempat salah kata sandi) dan `No. 10–20`.
   - Namun, pada seluruh folder artefak dan workspace **tidak terdapat satupun lampiran bukti** pasca-*redesign* `13 Des 2026` berupa: *screenshot* login/registrasi/CRUD/rekap/RLS sukses, berkas `.csv` ekspor rekap, tangkapan Console/Network menuju `byrhyqfvuwinwydhyywq.supabase.co`, ataupun tangkapan Supabase Table Editor. *(Foto `.user_uploaded/*.jpg` bertanggal `15–17 Nov 2026` berasal dari versi sebelum pembaruan `13 Des 2026` dan justru memperlihatkan galat lama seperti `User already registered`, sehingga tidak dapat dipakai sebagai bukti lulus `No. 9–20`).*
   - **Status Audit `No. 9–20`:** Lulus berdasarkan konfirmasi lisan/teks penguji di [Checklist_Pengujian_Ulang_QuickPresensi.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Checklist_Pengujian_Ulang_QuickPresensi.md), namun **bukti tertulis/visual belum tersedia (`PERLU KONFIRMASI PENULIS` untuk kelengkapan lampiran)**.
4. **Skenario `No. 24–26` (Host IP Wi-Fi Proyektor, Pemindaian Ponsel ke `absen.html`, dan `scanner.html` + `#liveCheckinTicker`):**
   - Tidak ditemukan foto, tangkapan layar hasil pemindaian kamera ponsel nyata, rekaman perubahan `QP_HOST_OVERRIDE`, ataupun log pembaruan *real-time* `#liveCheckinTicker`. **Status: `PERLU KONFIRMASI PENULIS`.**

---

## 4. Audit Status Pengujian `No. 21` dan `No. 30`

1. **`No. 21` — Uji Performa & Latensi Supabase Live Pasca-*Redesign* (`BELUM DIUJI`):**
   - **Pemeriksaan Bukti:** Pengujian performa yang tercatat di [Laporan_Uji_Performa.md](file:///C:/Users/dsp/.gemini/antigravity/brain/1fab24da-848c-497c-8428-890c9818063d/Laporan_Uji_Performa.md) dan berkas JSON terkait (`api_bench_results.json`, `chrome_audit_results.json`, `chrome_auth_audit.json`, `scalability_bench_results.json`) seluruhnya dijalankan pada **`1 Desember 2026`**—**sebelum** pembaruan tampilan *Campus Portal* dan perbaikan autentikasi (`13 Des 2026`), serta ketika host Supabase mengalami `ENOTFOUND`.
   - Pada `13–15 Desember 2026`, skrip yang dijalankan hanyalah render UI/responsivitas *mock* (`verify_responsive_audit.js`, `verify_all_pages.js`) dan pemeriksaan status HTTP `200` lokal (`verify_web.js`), bukan pengukuran beban CDN, Core Web Vitals, atau latensi kueri Supabase *live* versi terkini.
   - **Kesimpulan:** Pengujian `No. 21` **belum pernah dijalankan** pada versi terbaru dan **tidak boleh dinyatakan lulus**.

2. **`No. 30` — Uji Regresi *Fallback* Koordinat `targetLat`/`targetLon` pada `scanner.html` -> `js/presensi.js` (`BELUM DIUJI`):**
   - **Pemeriksaan Bukti & Kode:** Tidak ditemukan skrip uji, hasil eksekusi, maupun log yang menguji pemanggilan `PresensiModule.submitPresensi()` saat `userLat = null` dan `userLon = null`.
   - Pada kode aktif [js/presensi.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/js/presensi.js) baris `109–110`, ekspresi `latitude: latitude ? parseFloat(latitude) : targetLat` dan `longitude: longitude ? parseFloat(longitude) : targetLon` masih merujuk variabel `targetLat` dan `targetLon` yang belum didefinisikan pada fungsi `submitPresensi`.
   - **Kesimpulan:** Pengujian `No. 30` **belum pernah dijalankan** pada versi terbaru dan **tidak boleh dinyatakan lulus**.

---

## 5. Daftar Rekapitulasi Temuan Audit Berdasarkan Status

| Status | Item / Temuan Audit | Dasar Verifikasi & Tindak Lanjut yang Disarankan |
| :--- | :--- | :--- |
| **TERVERIFIKASI** | **Rumus Haversine & Pengiriman GPS Klien Nonaktif di `quickpresensi-web` (`17 Nov – 15 Des 2026`)** | Terverifikasi pada [js/geo.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/js/geo.js), [js/config.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/js/config.js), [js/presensi.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/js/presensi.js), [absen.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/absen.js), dan komit `abc0e76` (`12 Des 2026`) hingga `852d821` (`13 Des 2026`). Uji unit Node.js `No. 27` menghasilkan `0 m` dan `100 m` ($R_E = 6.371.000\text{ m}$). |
| **TERVERIFIKASI** | **QR Code Berperan Sebagai Rotasi Visual 10 Detik Tanpa Validasi Token Server** | Terverifikasi pada [layar-qr.html](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/layar-qr.html) (`startCountdown` & `buildAbsenUrl`), [absen.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/absen.js), [js/presensi.js](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/js/presensi.js), dan [supabase_schema.sql](file:///D:/Resensi%20Qr%20qode/quickpresensi-web/supabase_schema.sql). |
| **TERVERIFIKASI** | **Bukti Alat Uji Otomatis pada `9` Skenario (`No. 1–7, 22, 27`)** | Terverifikasi melalui `verify_responsive_audit.js`, `verify_all_pages.js`, dan `12` berkas `verify_*.png` (`13 Des 2026`). |
| **TERVERIFIKASI** | **Kesesuaian Referensi `[9]` (DOI) dan `[13]` (*Cronbach's alpha*) serta Audit `[4]–[21]`** | DOI `[9]` terkonfirmasi (`10.14569/IJACSA.2023.01404104`); `[13]` (`refrensi 20.pdf`) terkonfirmasi melaporkan *Cronbach's alpha* `0,855` (`0,870` terstandar) pada `40` responden; laporan rinci tersedia di [Audit_Referensi_10-21.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Audit_Referensi_10-21.md) & [Audit_Referensi_Lanjutan.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Audit_Referensi_Lanjutan.md). |
| **TERVERIFIKASI** | **Versi Antigravity IDE (`1.107.0`) dan Pengenal Model di Log Lokal** | Manifes aplikasi mencatat `Antigravity IDE` versi `1.107.0`; `transcript.jsonl` mencatat `"model"` = `gemini-3.8-flash-medium` dan `gemini-4-hydrogen-high`. *(Pencantuman di naskah menunggu keputusan penulis).* |
| **PERLU KONFIRMASI PENULIS** | **Tanggal Kejadian, Koordinat Terukur, & Versi *Deploy* Saat Kegagalan GPS Radius `50 m` (`No. 28–29`)** | Riwayat Git menunjukkan validasi aktif radius `50 m` ada pada fase Laravel (`3–7 Nov 2026`, dihapus `15 Des 2026`), sedangkan `quickpresensi-web` sejak `17 Nov 2026` (`abc0e76` `12 Des 2026`) sudah menonaktifkan GPS klien. Penulis perlu memastikan versi/*deploy* mana yang memicu penolakan `50 m` saat laporan `13 Des 2026`. |
| **PERLU KONFIRMASI PENULIS** | **Versi Layanan Google Gemini Eksternal & Format Penyebutan Model Antigravity** | Versi antarmuka Gemini eksternal tidak tercatat di log lokal; sekaligus perlu persetujuan penulis apakah pada artikel akan dicantumkan `Antigravity IDE v1.107.0` beserta pengenal model log (`gemini-3.8-flash-medium`, `gemini-4-hydrogen-high`) atau tetap diringkas tanpa kode internal. |
| **PERLU KONFIRMASI PENULIS** | **Kelengkapan Bukti Tertulis/Visual `No. 9–20` dan Hasil Aktual `No. 8, 23–26`** | `No. 9–20` (`12` skenario) dikonfirmasi lulus oleh penguji tanpa lampiran *screenshot*/CSV/log pasca-`13 Des 2026`; `No. 8` dan `No. 23–26` belum memiliki catatan hasil aktual tiap kontrol serta tangkapan layar/foto pindai ponsel nyata. |
| **PERLU KONFIRMASI PENULIS** | **Alamat Lengkap Afiliasi & Rentang Tanggal Aktual Tabel 1** | Alamat jalan, kota, kode pos, negara untuk `UIM` serta tanggal mulai–selesai tiap tahap pengembangan (`Tahap 1–3`) belum tersedia di artefak proyek. |
| **BELUM DIUJI** | **`No. 21` — Uji Performa & Latensi Supabase Live Pasca-*Redesign*** | Data performa terakhir berasal dari `1 Des 2026` (sebelum pembaruan `13 Des 2026` dan saat Supabase sempat `ENOTFOUND`). Belum ada pengujian ulang setelah pembaruan terakhir; **tidak boleh dinyatakan lulus**. |
| **BELUM DIUJI** | **`No. 30` — Uji Regresi *Fallback* `targetLat`/`targetLon` (`scanner.html` -> `js/presensi.js`)** | Belum ada eksekusi uji pada kondisi `latitude = null` dan `longitude = null` di `scanner.html`, padahal `targetLat`/`targetLon` pada `js/presensi.js` baris `109–110` belum didefinisikan; **tidak boleh dinyatakan lulus**. |

---

## 6. Opsi Pembaruan Naskah Menunggu Persetujuan Penulis

Sebelum dokumen utama diubah lebih lanjut, penulis diminta memberi konfirmasi atas hal berikut:
1. Konfirmasi versi *deploy*/rilis dan perkiraan waktu kejadian penolakan GPS radius `50 m` pada `No. 29` (apakah terjadi pada versi Laravel/Netlify sebelum penonaktifan GPS `17 Nov 2026` atau saat pengujian lain).
2. Keputusan pencantuman identitas **Antigravity IDE v1.107.0** (serta apakah pengenal model `gemini-3.8-flash-medium` / `gemini-4-hydrogen-high` perlu ditulis) dan informasi versi **Gemini** eksternal jika diketahui.
3. Konfirmasi alamat lengkap afiliasi UIM, jadwal aktual pengembangan (Tabel 1), serta ketersediaan lampiran bukti untuk `No. 8–20` dan `No. 23–26` (atau apakah status deskriptif tanpa lampiran dipertahankan apa adanya).
4. Konfirmasi apakah pengujian **`No. 21`** dan **`No. 30`** akan tetap dipertahankan sebagai **`Belum Diuji`** di naskah final atau akan dijalankan terlebih dahulu sebelum revisi akhir.

# Audit Lanjutan Referensi `[4]`–`[9]`, `[18]`, dan `[19]` — `Draf_Artikel_QuickPresensi_JuTISI.md`

Dokumen ini menyajikan hasil audit lanjutan terhadap referensi **`[4]`–`[9]`**, **`[18]`**, dan **`[19]`** pada [Draf_Artikel_QuickPresensi_JuTISI.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Draf_Artikel_QuickPresensi_JuTISI.md) berdasarkan pemeriksaan langsung berkas PDF asli di direktori `Refrensi/`, verifikasi catatan penerbit/repositori daring, penilaian relevansi terhadap topik QuickPresensi (*presensi berbasis web*, *QR Code dinamis*, *algoritma Haversine*, *Agile Scrum*), serta kecocokan setiap klaim kutipan di dalam isi artikel (baris `38`, `40`, `42`, `46`, `128`, `185`, dan `191`).

> **Status Kepatuhan Batasan Audit:**
> - Tidak ada referensi yang dihapus (termasuk `[18]` dan `[19]`).
> - Tidak ada sumber yang diganti atau dikarang.
> - Nomor sitasi dan teks isi pada [Draf_Artikel_QuickPresensi_JuTISI.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Draf_Artikel_QuickPresensi_JuTISI.md) tidak diubah selama proses audit ini berlangsung.
> - Dokumen ini melengkapi hasil audit `[10]`–`[21]` sebelumnya pada [Audit_Referensi_10-21.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Audit_Referensi_10-21.md).

---

## 1. Pengelompokan Hasil Audit

Berdasarkan lima parameter pemeriksaan *(keberadaan sumber, kesesuaian metadata, DOI, relevansi terhadap QuickPresensi, dan akurasi kutipan dalam isi artikel)*, kedelapan referensi dikelompokkan sebagai berikut:

| Kategori | Referensi | Ringkasan Alasan Pengelompokan |
| :--- | :---: | :--- |
| **TERVERIFIKASI** | **`[5]`** | Sumber PDF asli & penerbit (*Pertanika JST* / UPM) terkonfirmasi, metadata & DOI (`10.47836/pjst.31.1.18`) cocok 100%, relevan untuk konteks presensi QR + dashboard web + pembanding evaluasi `ISO 25010`, dan seluruh kutipan di isi artikel (`L38`, `L42`, `L128`, `L191`) akurat. |
| **PERLU PERBAIKAN** | **`[4]`**, **`[9]`**, **`[6]`**, **`[7]`**, **`[18]`**, **`[19]`** | • **`[4]`** (`refrensi 13.pdf`): Metadata & DOI sah, relevan, namun klaim kutipan pada `L38` dan `L42` tidak akurat terhadap isi PDF (*Smart-Hadir* sebenarnya memiliki aplikasi web dan tidak melaporkan uji beban 150–200 pengguna).<br>• **`[9]`** (`refrensi 5.pdf`): Sumber PDF & penerbit sah dan sangat relevan, namun **DOI belum dicantumkan** pada daftar pustaka (`L237`), `L40` keliru mengatribusikan **Haversine** (seharusnya **Ray Casting**), dan `L42` keliru menyatakan ketiadaan panel admin web serta uji 150–200 pengguna.<br>• **`[6]`** (`refrensi 2.pdf`) & **`[7]`** (`Refrensi 3.pdf`): Berkas PDF tersedia dan terlacak di ResearchGate (`[6]`) serta repositori Universitas Diyala (`[7]`), namun berstatus **laporan tugas akhir sarjana (skripsi S1 / *grey literature* non-*peer-reviewed*) tanpa DOI**; selain itu, `L42` keliru menyebut `[6]` tidak melaporkan pengujian empiris terukur (padahal Tabel 4.5 memuat `SUS = 71,5`), dan pemakaian `[6]` sebagai rujukan metodologis SUS pada `L128`/`L191` kurang tepat secara akademik.<br>• **`[18]`** (`Refrensi 19.pdf`) & **`[19]`** (`refrensi 16.pdf`): Keduanya **terverifikasi 100% secara bibliografis dan DOI** (jurnal *IJETAE* dan *SAGE*), namun **di luar domain** penelitian QuickPresensi (alat sensor jantung Arduino `[18]`; rekayasa produk fisik manufaktur `[19]`) sehingga pemakaiannya sebagai pembanding *state of the art* pada `L42` perlu dibersihkan setelah persetujuan penulis. |
| **TIDAK DAPAT DIVERIFIKASI** | **`[8]`** *(Substansi Ilmiah)* <br>*(+ validitas peer-review/DOI `[6]` & `[7]`)* | **Catatan Eksistensi Dokumen:** Seluruh 8 referensi tersedia sebagai PDF di folder `Refrensi/` dan terlacak secara daring (**0 referensi fiktif**).<br>**Ketidakmampuan Verifikasi Ilmiah pada `[8]` (`refrensi 1.pdf`):** Meskipun metadata prosiding *ICRDICCT '25* dan DOI SCITEPRESS (`10.5220/0013883300004919`) tercatat di penerbit, **isi makalah `[8]` tidak dapat diverifikasi kebenaran ilmiahnya** (indikasi parafrase otomatis, kontradiksi basis data `MYSQL` vs `SQLite`, Bagian `5.1 Model Evaluation` tanpa metrik angka dan berisi teks `LSTM`/`ARIA` peramalan fluktuasi harga, serta seluruh 14 referensi membahas harga komoditas/kecelakaan/bayi GSM — nol terkait presensi QR). Oleh karena itu, **`[8]` tidak boleh digunakan sebagai dasar klaim ilmiah**. Status *peer-review* dan DOI resmi untuk **`[6]`** dan **`[7]`** juga tidak dapat diverifikasi karena bukan publikasi berkala ilmiah. |

---

## 2. Audit Rinci per Referensi

### 2.1 Kelompok `TERVERIFIKASI`

#### `[5]` — R. B. Rivera, M. B. Asis, dan O. G. Bangayan (2023)
- **Entri Draf (`L229`):**  
  `[5] R. B. Rivera, M. B. Asis, and O. G. Bangayan, “Timekeeping and Immediate Monitoring of Employees by Consistently Advocating Time Consciousness and Honesty Using Enhanced Attendance Monitoring System (TIME CATCH Using EAMS),” *Pertanika Journal of Science & Technology*, vol. 31, no. 1, pp. 291–310, 2023, doi: 10.47836/pjst.31.1.18.`
- **Keberadaan Sumber & Penerbit:**  
  PDF asli tersedia lengkap di [refrensi 14.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/refrensi%2014.pdf) (20 halaman, hal. jurnal 291–310) dan terkonfirmasi pada situs resmi penerbit UPM (*Pertanika Journal of Science & Technology*, `upm.edu.my`).
- **Kesesuaian Metadata & DOI:**  
  Penulis dan urutannya (*Ronald Bautista Rivera, Maricar Bulan Asis, Oscar Gacutan Bangayan*), judul, nama jurnal, volume `31`, nomor `1`, halaman `291–310`, tahun `2023` (*published online* 9 November 2022), serta DOI `10.47836/pjst.31.1.18` **sesuai 100%**.
- **Relevansi terhadap QuickPresensi:**  
  **Sedang–Tinggi.** Membahas sistem presensi berbasis pembacaan kartu QR (statis tercetak) + pengenalan wajah pada klien desktop VB2010 yang terhubung ke basis data terpusat dan dashboard web PHP/MySQL AdminLTE, serta menggunakan instrumen kualitas `ISO 25010`. Tidak membahas QR Code dinamis, Haversine, maupun Agile Scrum (menggunakan *Prototyping*).
- **Kesesuaian dengan Kutipan dalam Isi Artikel:**
  - `L38`: Dikutip untuk keterbatasan perangkat sidik jari/biometrik (batas kapasitas 60 karyawan & kekhawatiran kontak fisik, hal. 291–292), sistem presensi berbasis QR/kepegawaian, serta capaian rerata `ISO 25010` sebesar `4,72 dari 5` (Tabel 9 hal. 308). **Sesuai.**
  - `L42`: Dikutip sebagai contoh domain kepegawaian. **Sesuai.**
  - `L128` & `L191`: Dikutip sebagai rujukan pembanding evaluasi kualitas berbasis `ISO 25010`. **Sesuai.**
- **Rekomendasi:** **DIPERTAHANKAN.**

---

### 2.2 Kelompok `PERLU PERBAIKAN`

#### `[4]` — C. S. Keau, C. K. On, M. H. A. Hijazi, dan M. M. Singh (2021)
- **Entri Draf (`L227`):**  
  `[4] C. S. Keau, C. K. On, M. H. A. Hijazi, and M. M. Singh, “Smart-Hadir – Mobile Based Attendance Management System,” *International Journal of Interactive Mobile Technologies (iJIM)*, vol. 15, no. 14, pp. 4–16, 2021, doi: 10.3991/ijim.v15i14.22677.`
- **Keberadaan Sumber & Penerbit:**  
  PDF asli tersedia lengkap di [refrensi 13.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/refrensi%2013.pdf) (13 halaman, hal. jurnal 4–16) dan terkonfirmasi pada penerbit *iJIM* (`online-journals.org`, Juli 2021).
- **Kesesuaian Metadata & DOI:**  
  Penulis (*Chung Seng Keau, Chin Kim On, Mohd Hanafi Ahmad Hijazi, Manmeet Mahinderjit Singh*), judul, jurnal, vol. `15`, no. `14`, hal. `4–16`, tahun `2021`, dan DOI `10.3991/ijim.v15i14.22677` **sesuai 100%**.
- **Relevansi terhadap QuickPresensi:**  
  **Tinggi.** Merupakan salah satu referensi utama pembanding QR Code dinamis dengan rotasi kode otomatis setiap **60 detik** (hal. 8) pada lingkungan kampus bersama NFC dan *beacon*. Tidak menggunakan algoritma Haversine maupun Agile Scrum.
- **Kesesuaian dengan Kutipan dalam Isi Artikel:**
  - `L40`, `L46`, `L185` *(rotasi QR 60 detik, NFC/beacon, dan kebutuhan pemasangan aplikasi seluler bagi mahasiswa)*: **Sesuai.**
  - `L38` *(masalah biaya/pemeliharaan perangkat keras khusus dan kebingungan login ID/kata sandi pada penggunaan awal, hal. 11; kebutuhan RAM >= 1 GB / ponsel seharga ~USD 80, hal. 7 & 10; risiko kebocoran data biometrik PII, Section 3.1 butir 7 hal. 8)*: **Sebagian Sesuai**, namun bagian *"ketidaksediaan pengguna memasang aplikasi baru untuk kegiatan insidental"* merupakan **ekstrapolasi penulis** yang tidak tertulis di PDF `[4]`, dan regulasi *GDPR* pada kalimat `[1], [4], [5]` tidak disebut dalam `[4]`.
  - `L42` *(dikutip pada klaim: "belum menyediakan panel administrasi web terpadu, serta rentan mengalami penundaan atau batas permintaan basis data cloud ketika 150 hingga 200 peserta memindai secara serentak dalam jendela waktu 10–15 detik [1], [4], [9]")*: **TIDAK SESUAI.** Pada PDF asli (hal. 5, 6, 7, 11), Smart-Hadir secara eksplisit menyatakan tersedia dalam versi **web, iOS, dan Android**, dilengkapi **aplikasi web (`.NET/ASP` + `MySQL` di *University Data Centre*) untuk fitur analisis kehadiran oleh dosen/admin**, serta **tidak melaporkan pengujian beban *cloud* 150–200 pengguna serentak**.
- **Rekomendasi:** **DIPERTAHANKAN dengan perbaikan redaksi kutipan** pada `L38` (pisahkan klaim yang benar-benar berasal dari `[4]`) dan `L42` (keluarkan `[4]` dari klaim ketiadaan panel web maupun klaim uji beban 150–200 peserta).

#### `[9]` — A. Nwabuwe, B. Sanghera, T. Alade, dan F. Olajide (2023)
- **Entri Draf (`L237`):**  
  `[9] A. Nwabuwe, B. Sanghera, T. Alade, and F. Olajide, “Fraud Mitigation in Attendance Monitoring Systems using Dynamic QR Code, Geofencing and IMEI Technologies,” *(IJACSA) International Journal of Advanced Computer Science and Applications*, vol. 14, no. 4, pp. 938–945, 2023.`
- **Keberadaan Sumber & Penerbit:**  
  PDF asli tersedia lengkap di [refrensi 5.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/refrensi%205.pdf) (8 halaman, hal. 938–945) dan terkonfirmasi pada situs penerbit *IJACSA* (`thesai.org`) serta repositori institusi *University of East Anglia* (`uea.ac.uk`).
- **Kesesuaian Metadata & DOI:**  
  Keempat penulis (*Augustine Nwabuwe, Baljinder Sanghera, Temitope Alade, Funminiyi Olajide*), judul, jurnal, vol. `14`, no. `4`, hal. `938–945`, tahun `2023` **sesuai**. **Kekurangan metadata:** DOI tidak tercetak pada berkas PDF dan **belum dicantumkan pada entri daftar pustaka `L237`**; penelusuran penerbit `thesai.org` mengonfirmasi DOI resminya adalah **`10.14569/IJACSA.2023.01404104`**.
- **Relevansi terhadap QuickPresensi:**  
  **Sangat Tinggi.** Menggabungkan QR Code dinamis berenkripsi Base64 dengan pembaruan setiap **20 detik**, *geofencing* poligonal via Google Maps API (*Ray Casting algorithm*), *IMEI binding* pada aplikasi Android peserta, dan dashboard web SPA ReactJS untuk admin/penyelenggara. Tidak memakai Haversine maupun Agile Scrum.
- **Kesesuaian dengan Kutipan dalam Isi Artikel:**
  - `L38` *(risiko penyalahgunaan foto QR statis)*, `L40` kalimat ke-2 *(Base64 setiap 20 detik + IMEI + geofencing poligonal Ray Casting)*, `L42` *(konteks perkuliahan)*, `L46` & `L185` *(perbandingan rotasi QR 20 detik)*: **Sesuai.**
  - `L40` kalimat ke-1 *(dikutip pada kelompok artikel yang "mengombinasikan QR Code dinamis dengan pembatasan wilayah geografis (geofencing) berbasis algoritma **Haversine** [1], [9], [11], [12]")*: **TIDAK SESUAI.** Makalah `[9]` **tidak menggunakan algoritma Haversine**, melainkan algoritma poligonal **Ray Casting** (`Algorithm 1`, hal. 942), yang bahkan bertentangan dengan kalimat ke-2 pada paragraf `L40` yang sama.
  - `L42` *(dikutip pada klaim: "belum menyediakan panel administrasi web terpadu, serta rentan mengalami penundaan atau batas permintaan basis data cloud ketika 150 hingga 200 peserta memindai secara serentak dalam jendela waktu 10–15 detik [1], [4], [9]")*: **TIDAK SESUAI.** Makalah `[9]` **telah menyediakan panel administrasi web SPA berbasis ReactJS** (`Section III.A`, `Fig. 6`, hal. 940 & 943), dan evaluasinya hanya melibatkan **2 pengguna** (`Section IV.A`, hal. 943), bukan 150–200 peserta serentak.
- **Rekomendasi:** **DIPERTAHANKAN dengan perbaikan wajib:** tambahkan `doi: 10.14569/IJACSA.2023.01404104` pada `L237`, hapus `[9]` dari sitasi Haversine pada `L40` kalimat ke-1, dan hapus `[9]` dari klaim ketiadaan panel web terpadu serta uji 150–200 pengguna pada `L42`.

#### `[6]` — I. Assurance (2023)
- **Entri Draf (`L231`):**  
  `[6] I. Assurance, “Frontend Implementation of an Online QR Code-Based Attendance System,” B.Sc. Project Report, Dept. of Computer Science, Univ. of Benin, Benin City, Nigeria, Jun. 2023.`
- **Keberadaan Sumber & Penerbit:**  
  PDF asli tersedia di [refrensi 2.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/refrensi%202.pdf) (81 halaman PDF / 75 halaman isi). Ditemukan pula entri proyek sarjana oleh *Assurance Ikogwe* (bimbingan Prof. A.O. Egwali, Dept. of Computer Science, University of Benin, Juni 2023) pada *ResearchGate*. Namun, dokumen ini berstatus **laporan tugas akhir sarjana (skripsi S1 / *grey literature*)** dan **bukan publikasi jurnal atau prosiding *peer-reviewed***.
- **Kesesuaian Metadata & DOI:**  
  Nama penulis, judul, jenis dokumen (*B.Sc. Project Report*), departemen, universitas, kota, dan bulan/tahun sesuai dengan halaman judul PDF. **Tidak memiliki DOI, ISSN, maupun penerbit ilmiah resmi.** Ditemukan pula sejumlah kekeliruan tipografi internal pada PDF (`Roaster`, `NACOS SMP`, loncatan penomoran gambar `4.1` ke `4.15`).
- **Relevansi terhadap QuickPresensi:**  
  **Rendah–Sedang.** Hanya membahas antarmuka *frontend* berbasis ReactJS + Tailwind CSS untuk registrasi ujian dan pencetakan/pemindaian kartu QR **statis** milik mahasiswa (sisi *backend* tidak didokumentasikan meski kode lampiran merujuk *endpoint* Axios/Firebase). Tidak membahas QR Code dinamis, algoritma Haversine, maupun Agile Scrum (memakai OOAD/Waterfall).
- **Kesesuaian dengan Kutipan dalam Isi Artikel:**
  - `L38` *(BYOD QR pada portal web pendaftaran ujian)* & `L42` *(konteks ujian)*: Sesuai secara deskriptif dengan isi laporan mahasiswa tersebut.
  - `L42` *(dikutip pada klaim: "belum melaporkan hasil pengujian empiris secara terukur [6]–[8]")*: **TIDAK SESUAI.** PDF `[6]` justru melaporkan 10 skenario uji fungsional (hal. 38–39) dan **evaluasi kuantitatif *System Usability Scale* (SUS)** pada 10 pengguna dengan total skor `715` dan rata-rata **`71,5`** (*Grade B / Good*, Tabel 4.5 hal. 47) — meskipun belum menguji beban/konkurensi *server*.
  - `L128` & `L191` *(dikutip sebagai rujukan evaluasi SUS)*: Secara faktual memang menggunakan SUS, tetapi merujuk skripsi S1 yang tidak melalui penelaahan sejawat (*peer review*) sebagai pembanding metodologis SUS untuk artikel jurnal JuTISI sangat lemah.
- **Rekomendasi:** **DISARANKAN DIHAPUS / DIGANTI** dengan artikel jurnal *peer-reviewed* yang tervalidasi (khususnya untuk pembanding metode SUS). Apabila tetap dipertahankan untuk sekadar contoh portal web ujian, redaksi `L42` wajib diperbaiki dan bobot akademiknya perlu disadari penulis.

#### `[7]` — H. I. Ibrahim dan I. S. Talfan (2021)
- **Entri Draf (`L233`):**  
  `[7] H. I. Ibrahim and I. S. Talfan, “Student attendance registration system based on QR code,” B.Sc. research project, College of Science, Univ. of Diyala, Diyala, Iraq, 2021.`
- **Keberadaan Sumber & Penerbit:**  
  PDF asli tersedia lengkap di [Refrensi 3.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/Refrensi%203.pdf) (41 halaman) dan terverifikasi pada halaman institusi Universitas Diyala (`uodiyala.edu.iq`) serta *ResearchGate* sebagai proyek kelulusan sarjana (bimbingan Dr. Burhan Mollan Salih, 1442 H / 2021 M). Berstatus **skripsi S1 (*grey literature*), bukan artikel jurnal/prosiding *peer-reviewed***.
- **Kesesuaian Metadata & DOI:**  
  Kedua penulis (*Haider Ismail Ibrahim, Israa Shadhan Talfan*), judul, institusi, dan tahun sesuai PDF. **Tidak memiliki DOI atau penerbit berkala ilmiah.** PDF mengandung banyak kesalahan ketik (`ABSTRUCT`, `CHPTER`, `Collage of Science`).
- **Relevansi terhadap QuickPresensi:**  
  **Rendah–Sedang.** Mengembangkan aplikasi seluler Flutter + Firebase untuk presensi perkuliahan dengan kode QR **statis tidak terenkripsi** (*"unencrypted QR code"*, hal. 7) dan validasi waktu kedaluwarsa dasar (hal. 23). Tidak menggunakan sistem presensi berbasis web sebagai antarmuka peserta/utama, tidak memakai rotasi QR dinamis berbasis jendela waktu singkat, tidak memakai Haversine, dan tidak memakai Agile Scrum.
- **Kesesuaian dengan Kutipan dalam Isi Artikel:**
  - `L38` *(aplikasi mobile QR & kerentanan QR statis/tak terenkripsi)* dan `L42` *(konteks perkuliahan serta belum adanya metrik pengujian empiris terukur — pengujian hanya berupa pemasangan di >30 ponsel Android, hal. 15)*: **Sesuai** secara faktual terhadap isi laporan.
- **Rekomendasi:** **DISARANKAN DIHAPUS / DIGANTI** dengan artikel jurnal *peer-reviewed* tentang kelemahan QR statis pada sistem presensi mobile agar seluruh daftar pustaka bertumpu pada sumber ilmiah terverifikasi (*peer-reviewed*).

#### `[18]` — R. Perez-Siguas, H. Matta-Solis, dan E. Matta-Solis (2022)
- **Entri Draf (`L255`):**  
  `[18] R. Perez-Siguas, H. Matta-Solis, and E. Matta-Solis, “Design of a Mobile Application to Improve the Treatment of Patients with Heart Problems using Pulse Sensors with Arduino,” *International Journal of Emerging Technology and Advanced Engineering (IJETAE)*, vol. 12, no. 3, pp. 9–18, Mar. 2022, doi: 10.46338/ijetae0322_02.`
- **Keberadaan Sumber & Penerbit:**  
  PDF asli tersedia lengkap di [Refrensi 19.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/Refrensi%2019.pdf) (10 halaman) dan terkonfirmasi pada situs penerbit *IJETAE* (`ijetae.com`).
- **Kesesuaian Metadata & DOI:**  
  Seluruh penulis, judul, jurnal, vol. `12`, no. `3`, hal. `9–18`, Mar. `2022`, serta DOI `10.46338/ijetae0322_02` **sesuai 100%** (konsisten dengan [Audit_Referensi_10-21.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Audit_Referensi_10-21.md)).
- **Relevansi terhadap QuickPresensi:**  
  **Tidak Relevan (Di Luar Domain).** Topik penelitiannya adalah aplikasi seluler kesehatan/kardiologi berbasis sensor detak jantung Arduino dan *mockup* Balsamiq (dengan RUP/4 sprint). Sama sekali **tidak membahas** sistem presensi web, QR Code dinamis, maupun algoritma Haversine.
- **Kesesuaian dengan Kutipan dalam Isi Artikel:**
  - `L42` *(dikutip pada: "namun beberapa kajian masih berhenti pada tahap rancangan konseptual, prototipe awal, atau studi kasus kecil tanpa kelompok kontrol dan pengukuran kualitas menyeluruh [18]–[20]")*: Secara sempit memang benar `[18]` berhenti pada tahap prototipe/desain UI awal tanpa evaluasi menyeluruh, tetapi menjadikannya pembanding *research gap* sistem presensi berbasis web tidak tepat secara konteks keilmuan.
- **Rekomendasi:** **DISARANKAN DIHAPUS** (dengan persetujuan penulis; belum dihapus saat ini sesuai ketentuan audit) agar rentang sitasi pada `L42` tidak memuat literatur kesehatan Arduino.

#### `[19]` — T. Žužek, J. Kušar, L. Rihar, dan T. Berlec (2020)
- **Entri Draf (`L257`):**  
  `[19] T. Žužek, J. Kušar, L. Rihar, and T. Berlec, “Agile-Concurrent hybrid: A framework for concurrent product development using Scrum,” *Concurrent Engineering: Research and Applications*, vol. 28, no. 4, pp. 255–264, 2020, doi: 10.1177/1063293X20958541.`
- **Keberadaan Sumber & Penerbit:**  
  PDF asli tersedia lengkap di [refrensi 16.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/refrensi%2016.pdf) (10 halaman) dan terkonfirmasi pada penerbit *SAGE Journals*.
- **Kesesuaian Metadata & DOI:**  
  Keempat penulis (*Tena Žužek, Janez Kušar, Lidija Rihar, Tomaž Berlec*), judul, jurnal, vol. `28`, no. `4`, hal. `255–264`, tahun `2020`, serta DOI `10.1177/1063293X20958541` **sesuai 100%** (konsisten dengan [Audit_Referensi_10-21.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Audit_Referensi_10-21.md)).
- **Relevansi terhadap QuickPresensi:**  
  **Sangat Lemah / Di Luar Domain.** Membahas kerangka konseptual *Concurrent Engineering* + Scrum untuk **pengembangan produk fisik/manufaktur** (perangkat keras/otomotif), bukan pengembangan aplikasi web, bukan sistem presensi/QR/Haversine, dan bukan pengembangan tunggal (*solo developer*).
- **Kesesuaian dengan Kutipan dalam Isi Artikel:**
  - `L42` *(rentang `[18]–[20]`)*: Memang merupakan kerangka konseptual yang belum diuji secara empiris, namun domainnya manufaktur produk fisik sehingga kurang tepat dijadikan pembanding *gap* sistem presensi web pada paragraf tersebut.
- **Rekomendasi:** **DISARANKAN DIHAPUS / DIGANTI** (dengan persetujuan penulis; belum dihapus saat ini sesuai ketentuan audit), karena pendekatan iteratif Scrum pada QuickPresensi sudah lebih tepat dirujuk melalui `[13]`–`[16]` (atau pustaka rekayasa perangkat lunak web lain yang sebidang).

---

### 2.3 Kelompok `TIDAK DAPAT DIVERIFIKASI`

#### `[8]` — P. J. V. Kumar, P. Madarvali, B. Mahesh, J. G. Reddy, C. Mahidhar, dan D. S. Reddy (2025) *(Tidak Dapat Diverifikasi Secara Substansi Ilmiah)*
- **Entri Draf (`L235`):**  
  `[8] P. J. V. Kumar, P. Madarvali, B. Mahesh, J. G. Reddy, C. Mahidhar, and D. S. Reddy, “QR Code-Based Attendance System Using Deep Learning,” in *Proc. 1st Int. Conf. on Research and Development in Information, Communication, and Computing Technologies (ICRDICCT‘25)*, vol. 2, 2025, pp. 383–388, doi: 10.5220/0013883300004919.`
- **Keberadaan Sumber, Metadata & DOI:**  
  PDF asli tersedia di [refrensi 1.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/refrensi%201.pdf) (6 halaman, hal. prosiding 383–388) dan entri bibliografi beserta DOI `10.5220/0013883300004919` tercatat di situs penerbit **SCITEPRESS** (*ICRDICCT '25*, Vol. 2, ISBN `978-989-758-777-1`). Penulisan nama penulis lengkap di PDF/SCITEPRESS adalah *P. Jacob Vijaya Kumar, Patan Madarvali, Basapuram Mahesh, Jammana Govardhan Reddy, Chakali Mahidhar, dan Dwaram Satish Reddy* (pada draf sudah diringkas sesuai konvensi inisial IEEE).
- **Alasan Masuk Kategori `TIDAK DAPAT DIVERIFIKASI` (Substansi & Integritas Ilmiah):**  
  Walaupun berkas PDF dan catatan DOI prosidingnya ada secara daring, **klaim ilmiah, metode, dan hasil pada makalah `[8]` tidak dapat diverifikasi kebenarannya** karena ditemukan cacat integritas serius di dalam isi PDF:
  1. Kalimat dengan gejala parafrase otomatis yang mengganggu makna (*`"deep gaining knowledge of"`*, *`"deep mastering"`*, *`"terrible lights conditions"`*, *`"roll wide variety"`*).
  2. Kontradiksi arsitektur basis data internal antara `MYSQL` (hal. 385) dan `SQLite` (hal. 386).
  3. Subbagian `5.1 Model Evaluation` (hal. 387) **tidak menyajikan angka metrik evaluasi sama sekali**, dan justru memuat uraian model peramalan deret waktu harga komoditas: *`"LSTM (Captures long-range dependencies in price fluctuations)"`* serta *`"ARIA (Classic model for time-series forecasting)"`*.
  4. **Seluruh 14 daftar pustaka pada hal. 388 tidak satu pun membahas presensi atau QR Code**, melainkan membahas prediksi harga komoditas pertanian, filter udara, kecelakaan mobil, dan pengawasan bayi berbasis GSM.
- **Relevansi & Kesesuaian dengan Kutipan (`L38`, `L42`):**  
  Secara teknis memang *tidak melaporkan hasil pengujian empiris terukur* seperti dikutip pada `L42` (`[6]–[8]`), namun sumber dengan ketidaksesuaian isi fatal seperti ini **tidak layak dijadikan dasar klaim ilmiah**.
- **Rekomendasi:** **WAJIB DIHAPUS / DIGANTI** dengan referensi prosiding/jurnal *peer-reviewed* yang sahih dan dapat diverifikasi metodenya (setelah persetujuan penulis; belum dihapus saat ini).

> **Catatan Tambahan untuk `[6]` dan `[7]`:** Meskipun berkas fisik PDF `[6]` dan `[7]` ada dan terlacak sebagai laporan mahasiswa di ResearchGate (`[6]`) serta halaman Universitas Diyala (`[7]`), **status publikasi ilmiah *peer-reviewed* dan DOI keduanya juga tidak dapat diverifikasi** karena memang merupakan tugas akhir S1 (*unpublished student project report*).

---

## 3. Matriks Rekomendasi Akhir

Sesuai ketentuan, **tidak ada referensi maupun nomor sitasi pada [Draf_Artikel_QuickPresensi_JuTISI.md](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Draf_Artikel_QuickPresensi_JuTISI.md) yang diubah sebelum seluruh persetujuan penulis diberikan**. Berikut matriks keputusan yang direkomendasikan untuk tahap revisi naskah berikutnya:

| No. | Berkas PDF | Status Kategori Audit | Keputusan yang Direkomendasikan | Alasan & Tindak Lanjut pada Naskah |
| :---: | :--- | :---: | :---: | :--- |
| **`[4]`** | [refrensi 13.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/refrensi%2013.pdf) | `PERLU PERBAIKAN` | **DIPERTAHANKAN** *(revisi redaksi kutipan)* | Metadata/DOI sahih dan relevan (QR rotasi 60 detik), tetapi keluarkan `[4]` dari klaim ketiadaan panel web & uji beban 150–200 pengguna pada `L42`, serta perbaiki klaim GDPR / keengganan acara insidental pada `L38`. |
| **`[5]`** | [refrensi 14.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/refrensi%2014.pdf) | `TERVERIFIKASI` | **DIPERTAHANKAN** | Seluruh metadata, DOI `10.47836/pjst.31.1.18`, relevansi dashboard web/QR, dan akurasi kutipan (`L38`, `L42`, `L128`, `L191`) cocok 100%. |
| **`[6]`** | [refrensi 2.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/refrensi%202.pdf) | `PERLU PERBAIKAN` *(skripsi S1, tanpa DOI)* | **DIHAPUS / DIGANTI** *(disarankan)* | Hanya laporan B.Sc. *frontend-only* non-*peer-reviewed* tanpa DOI; klaim `L42` salah karena `[6]` menyajikan data SUS `71,5` (`n = 10`), dan tidak kuat menjadi rujukan SUS (`L128`, `L191`). |
| **`[7]`** | [Refrensi 3.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/Refrensi%203.pdf) | `PERLU PERBAIKAN` *(skripsi S1, tanpa DOI)* | **DIHAPUS / DIGANTI** *(disarankan)* | Meskipun kutipan `L38`/`L42` sesuai secara deskriptif, dokumen hanya berupa laporan B.Sc. non-*peer-reviewed* tanpa DOI dengan kualitas redaksional rendah. |
| **`[8]`** | [refrensi 1.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/refrensi%201.pdf) | `TIDAK DAPAT DIVERIFIKASI` *(substansi ilmiah)* | **DIHAPUS / DIGANTI** *(wajib)* | Walaupun DOI SCITEPRESS ada, isi makalah gagal diverifikasi secara ilmiah (teks model harga `LSTM`/`ARIA`, nol metrik uji, kontradiksi DB, 14 pustaka di luar topik). Jangan dipakai sebagai dasar klaim ilmiah. |
| **`[9]`** | [refrensi 5.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/refrensi%205.pdf) | `PERLU PERBAIKAN` | **DIPERTAHANKAN** *(revisi metadata + kutipan)* | Referensi inti ber-DOI (`10.14569/IJACSA.2023.01404104`). Wajib tambahkan DOI pada `L237`, hapus `[9]` dari sitasi **Haversine** di `L40` (karena `[9]` memakai **Ray Casting**), dan keluarkan `[9]` dari klaim ketiadaan panel web serta uji 150–200 pengguna pada `L42`. |
| **`[18]`** | [Refrensi 19.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/Refrensi%2019.pdf) | `PERLU PERBAIKAN` *(bibliografi valid, di luar domain)* | **DIHAPUS** *(menunggu persetujuan penulis)* | Metadata & DOI `10.46338/ijetae0322_02` valid, namun topik pasien jantung + sensor Arduino di luar domain sistem presensi web sehingga melemahkan sitasi `L42`. |
| **`[19]`** | [refrensi 16.pdf](file:///D:/Resensi%20Qr%20qode/penyusunan%20artikel/Refrensi/refrensi%2016.pdf) | `PERLU PERBAIKAN` *(bibliografi valid, di luar domain)* | **DIHAPUS / DIGANTI** *(menunggu persetujuan penulis)* | Metadata & DOI `10.1177/1063293X20958541` valid, namun membahas manufaktur/produk fisik konkuren, bukan sistem presensi web ataupun proyek *solo developer*. |

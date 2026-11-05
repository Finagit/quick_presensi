<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Mahasiswa;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PresensiController extends Controller
{
    /**
     * Menampilkan antarmuka pemindai QR Code untuk peserta / mahasiswa.
     */
    public function scanner()
    {
        $kegiatan = Kegiatan::withCount('presensi')
            ->where('status_kegiatan', 'aktif')
            ->latest('id_kegiatan')
            ->first() 
            ?? Kegiatan::withCount('presensi')->latest('id_kegiatan')->first();

        return view('scanner', compact('kegiatan'));
    }

    /**
     * Memproses input presensi baik dari hasil scan kamera (AJAX) maupun input NIM manual.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|string|max:20',
            'nama' => 'nullable|string|max:150',
            'nama_lengkap' => 'nullable|string|max:150',
            'qr_token' => 'nullable|string',
            'id_kegiatan' => 'nullable|integer',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $nim = trim($request->input('nim'));
        $namaInput = trim($request->input('nama') ?? $request->input('nama_lengkap') ?? '');

        // 1. Tentukan Acara / Kegiatan terkait
        $kegiatan = null;
        $token = $request->input('qr_token');

        // Jika token berformat query string (contoh: kegiatan_id=1&token=rahasia123)
        if ($token && str_contains($token, '=')) {
            parse_str($token, $parsed);
            if (!empty($parsed['kegiatan_id']) && !$request->filled('id_kegiatan')) {
                $request->merge(['id_kegiatan' => $parsed['kegiatan_id']]);
            }
            if (!empty($parsed['token'])) {
                $token = $parsed['token'];
            }
        }

        if ($request->filled('id_kegiatan')) {
            $kegiatan = Kegiatan::find($request->input('id_kegiatan'));
        }

        if (!$kegiatan && $token) {
            $kegiatan = Kegiatan::where('qr_token', $token)->first();
        }

        // Fallback ke kegiatan aktif saat ini
        if (!$kegiatan) {
            $kegiatan = Kegiatan::where('status_kegiatan', 'aktif')->latest()->first()
                     ?? Kegiatan::latest()->first();
        }

        if (!$kegiatan) {
            return $this->responseResult($request, false, 'Tidak ada sesi kegiatan yang sedang aktif saat ini.');
        }

        // 2. Periksa Status Sesi Kegiatan
        if ($kegiatan->status_kegiatan !== 'aktif') {
            return $this->responseResult($request, false, 'Sesi kegiatan ini telah ditutup atau selesai.');
        }

        // Multi-Tenancy Check: Jika dicatat oleh Admin (misal input manual), pastikan kegiatan milik sendiri
        if (Auth::check() && Auth::user()->isAdmin()) {
            if ($kegiatan->id_panitia !== Auth::id() && !Auth::user()->isSuperAdmin()) {
                return $this->responseResult($request, false, 'Akses Ditolak: Anda tidak memiliki izin untuk mencatat presensi pada kegiatan milik pihak lain.');
            }
        }

        // 3. Verifikasi Data Mahasiswa & Simpan Nama yang Diketik Panitia
        $mahasiswa = Mahasiswa::find($nim);
        if (!$mahasiswa) {
            // Jika belum terdaftar, simpan nama dari panitia (misal: 'Zidan'), jika kosong gunakan 'Mahasiswa ' . $nim
            $mahasiswa = Mahasiswa::create([
                'nim' => $nim,
                'nama_lengkap' => !empty($namaInput) ? $namaInput : ('Mahasiswa ' . $nim),
                'program_studi' => 'Fakultas Ilmu Komputer',
                'angkatan' => date('Y'),
            ]);
        } else {
            // Jika mahasiswa sudah ada di database dan panitia mengisi nama baru, update nama lengkapnya
            if (!empty($namaInput)) {
                $mahasiswa->update([
                    'nama_lengkap' => $namaInput,
                ]);
            }
        }

        // 4. Validasi Absen Ganda (Cek apakah NIM mahasiswa sudah tercatat pada kegiatan ini)
        $alreadyPresent = Presensi::where('id_kegiatan', $kegiatan->id_kegiatan)
            ->where('nim', $mahasiswa->nim)
            ->first();

        if ($alreadyPresent) {
            // Gagalkan proses dan kembalikan pesan error sesuai kriteria
            return $this->responseResult(
                $request, 
                false, 
                'Gagal: Anda sudah melakukan presensi sebelumnya!',
                [
                    'nama' => $mahasiswa->nama_lengkap,
                    'nim' => $mahasiswa->nim,
                    'waktu' => Carbon::parse($alreadyPresent->waktu_hadir)->format('H:i:s') . ' WIB',
                    'status' => $alreadyPresent->status,
                ]
            );
        }

        // 5. Fitur Anti-Curang: Sensor GPS Geolocation & Rumus Haversine
        // Titik koordinat pusat kampus (Latitude: -7.1706, Longitude: 113.4735)
        $kampusLat = -7.1706;
        $kampusLon = 113.4735;
        $maxRadius = 50; // Radius batas aman 50 meter
        $isAdmin = auth()->check() && auth()->user()->role === 'admin';

        $jarakMeter = null;
        if ($request->filled('latitude') && $request->filled('longitude')) {
            $userLat = (float) $request->input('latitude');
            $userLon = (float) $request->input('longitude');

            // Hitung jarak mahasiswa ke titik pusat kampus menggunakan Rumus Haversine
            $jarakMeter = $this->calculateHaversine($kampusLat, $kampusLon, $userLat, $userLon);

            // Jika jarak mahasiswa lebih dari 50 meter dari titik kampus, gagalkan presensi (kecuali input panitia admin)
            if ($jarakMeter > $maxRadius && !$isAdmin) {
                return $this->responseResult(
                    $request, 
                    false, 
                    'Presensi Ditolak! Anda berada di luar radius kampus'
                );
            }
        } else {
            // Jika dilakukan secara manual oleh Panitia (Admin), bypass kewajiban GPS browser
            if ($isAdmin) {
                $jarakMeter = 0.0;
            } else {
                return $this->responseResult(
                    $request, 
                    false, 
                    'Presensi Ditolak! Izin lokasi GPS diperlukan untuk memverifikasi posisi Anda di kampus.'
                );
            }
        }

        // 6. Penentuan Status: 'hadir' (tepat waktu) atau 'terlambat'
        // Toleransi keterlambatan 15 menit dari waktu_mulai kegiatan
        $waktuSekarang = Carbon::now();
        $batasToleransi = Carbon::parse($kegiatan->tanggal_kegiatan->format('Y-m-d') . ' ' . $kegiatan->waktu_mulai)->addMinutes(15);
        $status = $waktuSekarang->gt($batasToleransi) ? 'terlambat' : 'hadir';

        // 7. Simpan Record Presensi
        $presensi = Presensi::create([
            'id_kegiatan' => $kegiatan->id_kegiatan,
            'nim' => $mahasiswa->nim,
            'waktu_hadir' => $waktuSekarang,
            'status' => $status,
            'jarak_meter' => $jarakMeter,
            'latitude' => $request->latitude ?? $kampusLat,
            'longitude' => $request->longitude ?? $kampusLon,
            'user_agent' => $request->userAgent(),
            'ip_address' => $request->ip(),
        ]);

        return $this->responseResult($request, true, 'Presensi Berhasil!', [
            'nama' => $mahasiswa->nama_lengkap,
            'nim' => $mahasiswa->nim,
            'waktu' => $waktuSekarang->format('H:i:s') . ' WIB',
            'status' => $status,
            'status_label' => $status === 'hadir' ? 'Tepat Waktu' : 'Terlambat',
            'jarak' => ($jarakMeter !== null ? $jarakMeter . ' meter' : 'Verifikasi Panitia'),
        ]);
    }

    /**
     * Menampilkan halaman rekapitulasi kehadiran per kegiatan (Data Isolation).
     */
    public function rekap(Request $request, $id_kegiatan)
    {
        $kegiatan = Kegiatan::findOrFail($id_kegiatan);

        // Multi-Tenancy Check: Admin hanya dapat mengakses laporan kegiatan miliknya sendiri (Super Admin memiliki akses penuh)
        if ($kegiatan->id_panitia !== Auth::id() && !Auth::user()->isSuperAdmin()) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk melihat laporan rekap kegiatan milik pihak lain.');
        }

        // Query data kehadiran khusus untuk kegiatan yang dipilih
        $query = Presensi::where('id_kegiatan', $id_kegiatan)->with('mahasiswa');

        // Filter pencarian berdasarkan NIM atau Nama Mahasiswa (Logika OR)
        $search = $request->input('search') ?? $request->input('q');
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', '%' . $search . '%')
                  ->orWhereHas('mahasiswa', function ($m) use ($search) {
                      $m->where('nama_lengkap', 'like', '%' . $search . '%');
                  });
            });
        }

        // Filter status hadir/terlambat
        if ($request->filled('status') && in_array($request->status, ['hadir', 'terlambat'])) {
            $query->where('status', $request->status);
        }

        $attendees = $query->orderBy('waktu_hadir', 'desc')->get();

        // Hitung metrik ringkasan spesifik untuk kegiatan yang dipilih
        $tepatWaktu = Presensi::where('id_kegiatan', $id_kegiatan)->where('status', 'hadir')->count();
        $terlambat = Presensi::where('id_kegiatan', $id_kegiatan)->where('status', 'terlambat')->count();
        $totalHadir = $tepatWaktu + $terlambat;
        $kuota = $kegiatan->kuota_peserta;
        $belumHadir = max(0, $kuota - $totalHadir);
        $okupansiPersen = $kuota > 0 ? round(($totalHadir / $kuota) * 100) : 0;

        return view('rekap', compact(
            'kegiatan', 
            'attendees', 
            'tepatWaktu', 
            'terlambat', 
            'belumHadir', 
            'okupansiPersen', 
            'totalHadir'
        ));
    }

    /**
     * Mengekspor data presensi kegiatan ke file format .csv menggunakan stream native PHP (fputcsv).
     */
    public function export(Request $request, $id_kegiatan)
    {
        // 1. Tentukan kegiatan yang akan diekspor secara spesifik (Data Isolation & Multi-Tenancy Check)
        $kegiatan = Kegiatan::findOrFail($id_kegiatan);

        // Multi-Tenancy Check: Admin hanya dapat mengekspor data kegiatan miliknya sendiri (Super Admin memiliki akses penuh)
        if ($kegiatan->id_panitia !== Auth::id() && !Auth::user()->isSuperAdmin()) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk mengekspor data kegiatan milik pihak lain.');
        }

        // 2. Ambil data presensi khusus milik kegiatan yang dipilih
        $presensiList = Presensi::where('id_kegiatan', $id_kegiatan)
            ->with('mahasiswa')
            ->orderBy('waktu_hadir', 'asc')
            ->get();

        // 3. Nama file hasil unduhan sesuai permintaan
        $fileName = 'Rekap_Presensi_Kegiatan.csv';

        // 4. Header HTTP agar browser langsung memicu unduhan file CSV
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        // 5. Response Stream menggunakan fputcsv bawaan PHP tanpa package eksternal
        $callback = function () use ($presensiList) {
            $handle = fopen('php://output', 'w');

            // Tambahkan BOM (Byte Order Mark) UTF-8 agar karakter terbaca rapi di Microsoft Excel
            fputs($handle, "\xEF\xBB\xBF");

            // Header Kolom CSV sesuai kriteria: No, NIM, Nama, Waktu Absen
            fputcsv($handle, ['No', 'NIM', 'Nama', 'Waktu Absen']);

            // Baris Data Presensi
            $no = 1;
            foreach ($presensiList as $item) {
                $namaMhs = $item->mahasiswa->nama_lengkap ?? 'Peserta ' . $item->nim;
                $waktuAbsen = Carbon::parse($item->waktu_hadir)->format('Y-m-d H:i:s') . ' WIB';

                fputcsv($handle, [
                    $no++,
                    (string) $item->nim,
                    $namaMhs,
                    $waktuAbsen,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * API Endpoint untuk Live Feed Check-In pada Layar Proyektor (AJAX Polling).
     */
    public function liveFeed($id_kegiatan)
    {
        $kegiatan = Kegiatan::findOrFail($id_kegiatan);

        // Multi-Tenancy Check jika user terautentikasi sebagai Admin
        if (Auth::check() && Auth::user()->isAdmin()) {
            if ($kegiatan->id_panitia !== Auth::id() && !Auth::user()->isSuperAdmin()) {
                return response()->json(['error' => 'Akses ditolak.'], 403);
            }
        }

        $totalHadir = $kegiatan->presensi()->count();
        $persentase = $kegiatan->kuota_peserta > 0 
            ? round(($totalHadir / $kegiatan->kuota_peserta) * 100) 
            : 0;

        $recent = $kegiatan->presensi()
            ->with('mahasiswa')
            ->latest('waktu_hadir')
            ->take(3)
            ->get()
            ->map(function ($p) {
                return [
                    'nim' => $p->nim,
                    'nama' => $p->mahasiswa->nama_lengkap ?? 'Peserta',
                    'inisial' => strtoupper(substr($p->mahasiswa->nama_lengkap ?? 'P', 0, 2)),
                    'waktu_ago' => Carbon::parse($p->waktu_hadir)->diffForHumans(null, true) . ' lalu',
                    'status' => $p->status,
                ];
            });

        return response()->json([
            'total_hadir' => $totalHadir,
            'kuota' => $kegiatan->kuota_peserta,
            'persentase' => $persentase,
            'recent' => $recent,
        ]);
    }

    /**
     * Pembantu respon untuk kompatibilitas form web dan panggilan JSON (AJAX Kamera).
     */
    private function responseResult(Request $request, bool $success, string $message, array $data = [])
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => $success,
                'message' => $message,
                'data' => $data,
            ], $success ? 200 : 422);
        }

        if ($success) {
            return back()->with('presensi_sukses', array_merge(['message' => $message], $data));
        }

        return back()->with('presensi_gagal', $message);
    }

    /**
     * Algoritma Haversine Formula untuk mengukur jarak dua titik GPS di permukaan bumi.
     */
    private function calculateHaversine($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000; // Radius Bumi dalam meter
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return round($earthRadius * $c, 2);
    }
}


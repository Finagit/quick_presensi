<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Presensi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class KegiatanController extends Controller
{
    /**
     * Menampilkan daftar kegiatan panitia beserta statistiknya (Multi-Tenancy).
     * Super Admin dapat melihat seluruh kegiatan, sedangkan Admin biasa hanya melihat kegiatan miliknya sendiri.
     */
    public function index()
    {
        $user = Auth::user();
        $isSuperAdmin = $user && $user->isSuperAdmin();

        $query = Kegiatan::with('panitia')
            ->withCount('presensi')
            ->orderBy('created_at', 'desc');

        if (!$isSuperAdmin) {
            // Isolasi data: Admin hanya melihat kegiatan yang dibuat oleh akunnya sendiri
            $query->where('id_panitia', $user->id);
        }

        $kegiatans = $query->get();

        // Hitung statistik sesuai cakupan hak akses
        if ($isSuperAdmin) {
            $totalAktif = Kegiatan::where('status_kegiatan', 'aktif')->count();
            $totalPeserta = Presensi::count();
            $totalSelesai = Kegiatan::where('status_kegiatan', 'selesai')->count();
        } else {
            $totalAktif = Kegiatan::where('id_panitia', $user->id)->where('status_kegiatan', 'aktif')->count();
            $totalPeserta = Presensi::whereHas('kegiatan', function ($q) use ($user) {
                $q->where('id_panitia', $user->id);
            })->count();
            $totalSelesai = Kegiatan::where('id_panitia', $user->id)->where('status_kegiatan', 'selesai')->count();
        }

        return view('kegiatan', compact('kegiatans', 'totalAktif', 'totalPeserta', 'totalSelesai', 'isSuperAdmin'));
    }

    /**
     * Menyimpan kegiatan baru yang dibuat oleh panitia.
     * Identitas pembuat (id_panitia) otomatis disimpan berdasarkan akun admin yang sedang login.
     */
    public function store(Request $request)
    {
        // Normalisasi format tanggal jika dikirim dalam bentuk DD-MM-YYYY atau DD/MM/YYYY
        if ($request->filled('tanggal_kegiatan')) {
            $tgl = trim($request->input('tanggal_kegiatan'));
            if (preg_match('/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})$/', $tgl, $matches)) {
                $formatted = sprintf('%04d-%02d-%02d', $matches[3], $matches[2], $matches[1]);
                $request->merge(['tanggal_kegiatan' => $formatted]);
            }
        }

        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:200',
            'kategori' => 'nullable|string|max:100',
            'tanggal_kegiatan' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'lokasi_nama' => 'nullable|string|max:150',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'kuota_peserta' => 'required|integer|min:1',
            'is_dinamis' => 'nullable|boolean',
        ]);

        // Multi-Tenancy: Pastikan kegiatan terikat secara permanen dengan Admin yang sedang login
        $panitiaId = Auth::id();
        if (!$panitiaId) {
            abort(403, 'Akses Ditolak: Anda harus login sebagai Administrator untuk membuat kegiatan.');
        }

        // Generate Token QR unik & Secret TOTP
        $qrToken = 'SEC-' . strtoupper(Str::random(6));
        $totpSecret = strtoupper(Str::random(16));

        $kegiatan = Kegiatan::create([
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'kategori' => $validated['kategori'] ?? 'Seminar/Workshop',
            'tanggal_kegiatan' => $validated['tanggal_kegiatan'],
            'waktu_mulai' => $validated['waktu_mulai'],
            'waktu_selesai' => $validated['waktu_selesai'],
            'lokasi_nama' => $validated['lokasi_nama'] ?? 'Auditorium Gd. Rektorat Lt. 3',
            'latitude' => $request->filled('latitude') ? (float) $request->latitude : null,
            'longitude' => $request->filled('longitude') ? (float) $request->longitude : null,
            'kuota_peserta' => $validated['kuota_peserta'],
            'qr_token' => $qrToken,
            'totp_secret' => $totpSecret,
            'is_dinamis' => $request->has('is_dinamis') ? true : false,
            'id_panitia' => $panitiaId,
            'status_kegiatan' => 'aktif',
        ]);

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan "' . $kegiatan->nama_kegiatan . '" berhasil dibuat dan diterbitkan!');
    }

    /**
     * Memperbarui data kegiatan panitia termasuk koordinat lokasi.
     * Verifikasi kepemilikan data (Multi-Tenancy Check) mencegah admin lain mengubah via URL.
     */
    public function update(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        // Multi-Tenancy Check: Hanya pemilik kegiatan atau Super Admin yang boleh mengubah data
        if ($kegiatan->id_panitia !== Auth::id() && !Auth::user()->isSuperAdmin()) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk mengedit kegiatan milik pihak lain.');
        }

        // Normalisasi format tanggal jika dikirim dalam bentuk DD-MM-YYYY atau DD/MM/YYYY
        if ($request->filled('tanggal_kegiatan')) {
            $tgl = trim($request->input('tanggal_kegiatan'));
            if (preg_match('/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})$/', $tgl, $matches)) {
                $formatted = sprintf('%04d-%02d-%02d', $matches[3], $matches[2], $matches[1]);
                $request->merge(['tanggal_kegiatan' => $formatted]);
            }
        }

        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:200',
            'kategori' => 'nullable|string|max:100',
            'tanggal_kegiatan' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'lokasi_nama' => 'nullable|string|max:150',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'kuota_peserta' => 'required|integer|min:1',
            'is_dinamis' => 'nullable|boolean',
            'status_kegiatan' => 'nullable|in:aktif,selesai,dibatalkan',
        ]);

        $kegiatan->update([
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'kategori' => $validated['kategori'] ?? $kegiatan->kategori,
            'tanggal_kegiatan' => $validated['tanggal_kegiatan'],
            'waktu_mulai' => $validated['waktu_mulai'],
            'waktu_selesai' => $validated['waktu_selesai'],
            'lokasi_nama' => $validated['lokasi_nama'] ?? $kegiatan->lokasi_nama,
            'latitude' => $request->filled('latitude') ? (float) $request->latitude : null,
            'longitude' => $request->filled('longitude') ? (float) $request->longitude : null,
            'kuota_peserta' => $validated['kuota_peserta'],
            'is_dinamis' => $request->has('is_dinamis') ? true : false,
            'status_kegiatan' => $validated['status_kegiatan'] ?? $kegiatan->status_kegiatan,
        ]);

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan "' . $kegiatan->nama_kegiatan . '" dan data lokasi berhasil diperbarui!');
    }

    /**
     * Menghapus kegiatan beserta data presensinya.
     * Verifikasi kepemilikan data (Multi-Tenancy Check).
     */
    public function destroy($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        // Multi-Tenancy Check: Hanya pemilik kegiatan atau Super Admin yang boleh menghapus kegiatan
        if ($kegiatan->id_panitia !== Auth::id() && !Auth::user()->isSuperAdmin()) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk menghapus kegiatan milik pihak lain.');
        }

        $nama = $kegiatan->nama_kegiatan;
        $kegiatan->delete();

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan "' . $nama . '" beserta data presensinya berhasil dihapus.');
    }

    /**
     * Menampilkan layar display QR Code dinamis untuk proyektor/panitia.
     * Multi-Tenancy Check diterapkan jika ID spesifik diminta via URL.
     */
    public function layarQr($id = null)
    {
        $user = Auth::user();
        $isSuperAdmin = $user && $user->isSuperAdmin();

        if ($id) {
            $kegiatan = Kegiatan::findOrFail($id);

            // Multi-Tenancy Check: Cegah akses proyektor kegiatan milik admin lain
            if ($kegiatan->id_panitia !== $user->id && !$isSuperAdmin) {
                abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk menampilkan Layar QR kegiatan ini.');
            }
        } else {
            // Ambil kegiatan aktif milik admin yang sedang login
            $baseQuery = $isSuperAdmin ? Kegiatan::query() : Kegiatan::where('id_panitia', $user->id);
            $kegiatan = (clone $baseQuery)->where('status_kegiatan', 'aktif')->latest('id_kegiatan')->first()
                     ?? (clone $baseQuery)->latest('id_kegiatan')->first();
        }

        // Hitung total kehadiran saat ini
        $totalHadir = $kegiatan ? $kegiatan->presensi()->count() : 0;
        $kuota = $kegiatan ? $kegiatan->kuota_peserta : 200;
        $persentase = $kuota > 0 ? round(($totalHadir / $kuota) * 100) : 0;

        // Ambil 3 data presensi terakhir (Live Check-In)
        $liveCheckIns = $kegiatan ? $kegiatan->presensi()
            ->with('mahasiswa')
            ->latest('waktu_hadir')
            ->take(3)
            ->get() : collect();

        return view('layar-qr', compact('kegiatan', 'totalHadir', 'persentase', 'liveCheckIns'));
    }
}

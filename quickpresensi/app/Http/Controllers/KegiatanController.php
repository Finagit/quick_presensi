<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Presensi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class KegiatanController extends Controller
{
    /**
     * Menampilkan daftar kegiatan panitia beserta statistiknya.
     */
    public function index()
    {
        $kegiatans = Kegiatan::with('panitia')
            ->withCount('presensi')
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung statistik untuk Banner Hero
        $totalAktif = Kegiatan::where('status_kegiatan', 'aktif')->count();
        $totalPeserta = Presensi::count();
        $totalSelesai = Kegiatan::where('status_kegiatan', 'selesai')->count();

        return view('kegiatan', compact('kegiatans', 'totalAktif', 'totalPeserta', 'totalSelesai'));
    }

    /**
     * Menyimpan kegiatan baru yang dibuat oleh panitia.
     */
    public function store(Request $request)
    {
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

        // Cari ID Panitia default jika belum ada autentikasi sesi penuh
        $panitiaId = auth()->id() ?? User::where('role', 'panitia')->value('id') ?? 1;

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
     */
    public function update(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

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
     * Menampilkan layar display QR Code dinamis untuk proyektor/panitia.
     */
    public function layarQr($id = null)
    {
        $kegiatan = $id 
            ? Kegiatan::findOrFail($id) 
            : Kegiatan::where('status_kegiatan', 'aktif')->latest()->first();

        if (!$kegiatan) {
            $kegiatan = Kegiatan::latest()->first();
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


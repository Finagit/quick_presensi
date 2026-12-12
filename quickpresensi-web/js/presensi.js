/**
 * Presensi, Geofencing & Realtime Service Module
 * QuickPresensi Web
 */

const PresensiModule = {
  /**
   * Catat presensi peserta (dari Scan Kamera maupun Form Manual NIM)
   */
  async submitPresensi({ nim, nama, qr_token, id_kegiatan, latitude, longitude }) {
    try {
      const cleanNim = nim.trim();
      const cleanNama = nama ? nama.trim() : ('Mahasiswa ' + cleanNim);

      // 1. Dapatkan Kegiatan terkait
      let kegiatan = null;
      if (id_kegiatan) {
        const { data } = await window.supabaseClient.from('kegiatan').select('*').eq('id_kegiatan', id_kegiatan).single();
        kegiatan = data;
      }
      if (!kegiatan && qr_token) {
        let tokenSearch = qr_token;
        let extractedId = null;
        if (qr_token.includes('token=') || qr_token.includes('kegiatan_id=')) {
          const params = new URLSearchParams(qr_token);
          tokenSearch = params.get('token') || qr_token;
          extractedId = params.get('kegiatan_id') || params.get('id');
        }
        if (extractedId) {
          const { data } = await window.supabaseClient.from('kegiatan').select('*').eq('id_kegiatan', extractedId).single();
          kegiatan = data;
        }
        if (!kegiatan) {
          const { data } = await window.supabaseClient.from('kegiatan').select('*').eq('qr_token', tokenSearch).single();
          kegiatan = data;
        }
      }
      if (!kegiatan) {
        const { data } = await window.supabaseClient.from('kegiatan').select('*').eq('status_kegiatan', 'aktif').order('id_kegiatan', { ascending: false }).limit(1);
        kegiatan = data?.[0] || null;
      }

      if (!kegiatan) {
        return { success: false, message: 'Tidak ada sesi kegiatan yang sedang aktif saat ini.' };
      }

      if (kegiatan.status_kegiatan !== 'aktif') {
        return { success: false, message: 'Sesi kegiatan ini telah ditutup atau selesai.' };
      }

      // 2. Simpan / Perbarui Data Mahasiswa
      const { data: mhsExist } = await window.supabaseClient.from('mahasiswa').select('*').eq('nim', cleanNim).single();
      if (!mhsExist) {
        await window.supabaseClient.from('mahasiswa').insert({
          nim: cleanNim,
          nama_lengkap: cleanNama,
          program_studi: 'Fakultas Ilmu Komputer',
          angkatan: new Date().getFullYear()
        });
      } else if (nama && nama.trim()) {
        await window.supabaseClient.from('mahasiswa').update({ nama_lengkap: cleanNama }).eq('nim', cleanNim);
      }

      // 3. Validasi Presensi Ganda
      const { data: existingPresensi } = await window.supabaseClient.from('presensi')
        .select('*')
        .eq('id_kegiatan', kegiatan.id_kegiatan)
        .eq('nim', cleanNim)
        .single();

      if (existingPresensi) {
        const timeStr = new Date(existingPresensi.waktu_hadir).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
        return {
          success: false,
          isDuplicate: true,
          message: 'Gagal: Anda sudah melakukan presensi sebelumnya!',
          data: {
            nama: cleanNama,
            nim: cleanNim,
            waktu: timeStr,
            status: existingPresensi.status
          }
        };
      }

      // 4. GPS / Geofencing dinonaktifkan (Presensi Cepat)
      let jarakMeter = 0;

      // 5. Penentuan Status Hadir / Terlambat
      // Toleransi 15 menit dari jam mulai
      const now = new Date();
      let status = 'hadir';
      if (kegiatan.waktu_mulai) {
        const [h, m] = kegiatan.waktu_mulai.split(':');
        const batasWaktu = new Date(kegiatan.tanggal_kegiatan);
        batasWaktu.setHours(parseInt(h), parseInt(m) + 15, 0, 0);
        if (now > batasWaktu) {
          status = 'terlambat';
        }
      }

      // 6. Simpan ke Database
      const newRecord = {
        id_kegiatan: kegiatan.id_kegiatan,
        nim: cleanNim,
        waktu_hadir: now.toISOString(),
        status,
        jarak_meter: jarakMeter,
        latitude: latitude ? parseFloat(latitude) : targetLat,
        longitude: longitude ? parseFloat(longitude) : targetLon,
        user_agent: navigator.userAgent
      };

      const { data: inserted, error: insertErr } = await window.supabaseClient.from('presensi').insert(newRecord);
      if (insertErr) {
        return { success: false, message: 'Gagal menyimpan presensi: ' + insertErr.message };
      }

      return {
        success: true,
        message: 'Presensi Berhasil!',
        data: {
          nama: cleanNama,
          nim: cleanNim,
          waktu: now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB',
          status,
          status_label: status === 'hadir' ? 'Tepat Waktu' : 'Terlambat',
          jarak: jarakMeter ? `${jarakMeter} meter` : 'Verifikasi Sistem'
        }
      };
    } catch (err) {
      return { success: false, message: 'Terjadi kesalahan sistem: ' + err.message };
    }
  },

  /**
   * Ekspor data presensi ke format CSV (Excel-compatible dengan UTF-8 BOM)
   */
  exportToCsv(kegiatanNama, attendeeList, mahasiswaMap) {
    const headers = ['No', 'NIS / NIM', 'Nama Lengkap', 'Kelas / Rombel', 'Waktu Presensi', 'Status Kehadiran', 'Metode / Keterangan'];
    const rows = (attendeeList || []).map((p, idx) => {
      const mhs = (mahasiswaMap && mahasiswaMap[p.nim]) || {};
      const nama = p.nama || mhs.nama_lengkap || ('Peserta ' + p.nim);
      const kelas = p.kelas || mhs.program_studi || '-';
      const waktu = p.waktu_hadir ? new Date(p.waktu_hadir).toLocaleString('id-ID') : '-';
      const statusLabel = p.statusKehadiran || (p.status === 'hadir' ? 'Hadir' : (p.status === 'terlambat' ? 'Hadir (Terlambat)' : 'Belum Hadir'));
      const metode = p.metode || (p.jarak_meter ? `${p.jarak_meter} m (Sensor QR)` : (p.waktu_hadir ? 'Scan QR' : '-'));

      return [
        idx + 1,
        `'${p.nim}`,
        `"${nama.replace(/"/g, '""')}"`,
        `"${kelas.replace(/"/g, '""')}"`,
        `"${waktu}"`,
        `"${statusLabel}"`,
        `"${metode.replace(/"/g, '""')}"`
      ].join(',');
    });

    const csvContent = '\uFEFF' + [headers.join(','), ...rows].join('\r\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `Rekap_Presensi_${(kegiatanNama || 'Kegiatan').replace(/[\s\W]+/g, '_')}.csv`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  }
};

window.PresensiModule = PresensiModule;


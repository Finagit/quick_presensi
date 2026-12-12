/**
 * Konfigurasi Supabase untuk QuickPresensi Web
 * 
 * Pengguna dapat memasukkan SUPABASE_URL dan SUPABASE_ANON_KEY langsung di sini,
 * atau menyimpannya melalui localStorage browser.
 */
const CONFIG = {
  // Konfigurasi Project Supabase Resmi QuickPresensi
  SUPABASE_URL: (function () {
    const saved = localStorage.getItem('QP_SUPABASE_URL');
    if (!saved || saved.includes('xyzcompany.supabase.co')) {
      const liveUrl = 'https://byrhyqfvuwinwydhyywq.supabase.co';
      localStorage.setItem('QP_SUPABASE_URL', liveUrl);
      return liveUrl;
    }
    return saved;
  })(),
  SUPABASE_ANON_KEY: (function () {
    const saved = localStorage.getItem('QP_SUPABASE_ANON_KEY');
    if (!saved || saved.includes('dummy_anon_key')) {
      const liveKey = 'sb_publishable_wbbU1wpHX-uObUr-j6XeZA_9KZfOOTq';
      localStorage.setItem('QP_SUPABASE_ANON_KEY', liveKey);
      return liveKey;
    }
    return saved;
  })(),

  // Identitas Pemilik Sistem (Super Admin)
  SUPERADMIN_EMAIL: 'finasuperadmin@gmail.com',
  SUPERADMIN_EMAILS: ['finasuperadmin@gmail.com', 'finanurullayali04@gmail.com', 'ceomuda@gmail.com'],
  SUPERADMIN_NAME: 'Fina Layali',

  // Koordinat Default Kampus (Pusat Geofencing)
  KAMPUS_LAT: -7.1706,
  KAMPUS_LON: 113.4735,
  MAX_RADIUS_METER: 50,

  // Simpan kredensial baru
  saveSupabaseConfig(url, key) {
    if (url) localStorage.setItem('QP_SUPABASE_URL', url.trim());
    if (key) localStorage.setItem('QP_SUPABASE_ANON_KEY', key.trim());
    window.location.reload();
  }
};

window.CONFIG = CONFIG;


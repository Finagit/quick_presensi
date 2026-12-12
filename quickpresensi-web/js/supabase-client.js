/**
 * Supabase Client Initialization & Local Mock Fallback
 * QuickPresensi Web
 */

(function () {
  const isMock = !window.CONFIG.SUPABASE_URL || 
                 window.CONFIG.SUPABASE_URL.includes('xyzcompany.supabase.co');

  let client = null;

  if (!isMock && window.supabase) {
    try {
      client = window.supabase.createClient(
        window.CONFIG.SUPABASE_URL,
        window.CONFIG.SUPABASE_ANON_KEY,
        {
          auth: {
            persistSession: true,
            autoRefreshToken: true,
            detectSessionInUrl: false,
            storage: window.localStorage,
            lock: (name, acquireTimeout, fn) => fn()
          }
        }
      );
      client.isMock = false;
      console.log('✅ Terhubung ke Supabase Cloud:', window.CONFIG.SUPABASE_URL);
    } catch (e) {
      console.warn('⚠️ Gagal inisialisasi Supabase SDK, beralih ke Mock Mode:', e);
      client = null;
    }
  }

  // Fallback Local Database (Mock Storage untuk testing lokal offline)
  if (!client) {
    console.log('ℹ️ Menggunakan Mode Lokal (Local Storage Database) untuk pengujian lokal.');

    // Inisialisasi data awal lokal jika belum ada
    if (!localStorage.getItem('QP_MOCK_INIT')) {
      const defaultUsers = [
        {
          id: 'usr-superadmin',
          name: 'Fina Layali',
          email: 'ceomuda@gmail.com',
          role: 'superadmin',
          instansi: 'Owner & Pemilik KuickPresensi',
          username: 'fina',
          is_active: true
        },
        {
          id: 'usr-admin-1',
          name: 'Dani',
          email: 'admin@fasilkom.ac.id',
          role: 'admin',
          instansi: 'Teknik Informatika UIM',
          username: 'dani',
          is_active: true
        },
        {
          id: 'usr-peserta-1',
          name: 'Aditya Maulana Pratama',
          email: 'peserta@fasilkom.ac.id',
          role: 'peserta',
          instansi: 'Teknik Informatika UIM',
          username: '2110511042',
          is_active: true
        }
      ];

      const defaultMahasiswa = [
        { nim: '2110511042', nama_lengkap: 'Aditya Maulana Pratama', program_studi: 'Teknik Informatika', angkatan: 2021 },
        { nim: '2110511018', nama_lengkap: 'Ahmad Fauzi', program_studi: 'Sistem Informasi', angkatan: 2021 },
        { nim: '2210512033', nama_lengkap: 'Siti Nurhaliza', program_studi: 'Teknik Informatika', angkatan: 2022 },
        { nim: '2010511044', nama_lengkap: 'Kevin Sanjaya', program_studi: 'Ilmu Komputer', angkatan: 2020 },
        { nim: '2310514012', nama_lengkap: 'Nabila Putri', program_studi: 'Sains Data', angkatan: 2023 }
      ];

      const todayStr = new Date().toISOString().split('T')[0];

      const defaultKegiatan = [
        {
          id_kegiatan: 1,
          nama_kegiatan: 'Seminar Nasional AI & Karir Teknologi 2025',
          deskripsi: 'Seminar seputar perkembangan kecerdasan buatan dan prospek karir di era digital.',
          kategori: 'Seminar/Workshop',
          tanggal_kegiatan: todayStr,
          waktu_mulai: '09:00',
          waktu_selesai: '12:00',
          lokasi_nama: 'Auditorium Gedung Rektorat Lt. 3 • BEM Fasilkom',
          latitude: -7.1706,
          longitude: 113.4735,
          radius_meter: 50,
          kuota_peserta: 200,
          qr_token: 'SEC-98A2F1',
          totp_secret: 'JBSWY3DPEHPK3PXP',
          is_dinamis: true,
          id_panitia: 'usr-admin-1',
          status_kegiatan: 'aktif'
        }
      ];

      const defaultPresensi = [
        { id_presensi: 1, id_kegiatan: 1, nim: '2110511018', waktu_hadir: new Date().toISOString(), status: 'hadir', jarak_meter: 12.5 },
        { id_presensi: 2, id_kegiatan: 1, nim: '2210512033', waktu_hadir: new Date().toISOString(), status: 'hadir', jarak_meter: 25.0 },
        { id_presensi: 3, id_kegiatan: 1, nim: '2010511044', waktu_hadir: new Date().toISOString(), status: 'terlambat', jarak_meter: 45.2 }
      ];

      localStorage.setItem('QP_MOCK_USERS', JSON.stringify(defaultUsers));
      localStorage.setItem('QP_MOCK_MHS', JSON.stringify(defaultMahasiswa));
      localStorage.setItem('QP_MOCK_KEGIATAN', JSON.stringify(defaultKegiatan));
      localStorage.setItem('QP_MOCK_PRESENSI', JSON.stringify(defaultPresensi));
      localStorage.setItem('QP_MOCK_LOGS', JSON.stringify([]));
      localStorage.setItem('QP_MOCK_INIT', 'true');
    }

    // Mock client API adapter
    client = {
      isMock: true,
      auth: {
        async getSession() {
          const sessionUser = JSON.parse(localStorage.getItem('QP_SESSION_USER') || 'null');
          return { data: { session: sessionUser ? { user: sessionUser } : null }, error: null };
        },
        async getUser() {
          const sessionUser = JSON.parse(localStorage.getItem('QP_SESSION_USER') || 'null');
          return { data: { user: sessionUser }, error: null };
        },
        async signInWithPassword({ email, password }) {
          const users = JSON.parse(localStorage.getItem('QP_MOCK_USERS') || '[]');
          const user = users.find(u => u.email.toLowerCase() === email.toLowerCase());
          if (!user) {
            return { data: null, error: { message: 'Kredensial email atau password tidak sesuai.' } };
          }
          if (user.is_active === false) {
            return { data: null, error: { message: 'Akun Anda dinonaktifkan oleh administrator.' } };
          }
          user.last_login_at = new Date().toISOString();
          user.last_active_at = new Date().toISOString();
          localStorage.setItem('QP_SESSION_USER', JSON.stringify(user));
          return { data: { user, session: { user } }, error: null };
        },
        async signUp({ email, password, options }) {
          const users = JSON.parse(localStorage.getItem('QP_MOCK_USERS') || '[]');
          const exists = users.find(u => u.email.toLowerCase() === email.toLowerCase());
          if (exists) {
            return { data: null, error: { message: 'Email sudah terdaftar dalam sistem.' } };
          }
          const isOwner = email.toLowerCase() === window.CONFIG.SUPERADMIN_EMAIL.toLowerCase();
          const newUser = {
            id: 'usr-' + Date.now(),
            email,
            name: isOwner ? window.CONFIG.SUPERADMIN_NAME : (options?.data?.name || email.split('@')[0]),
            role: isOwner ? 'superadmin' : (options?.data?.role || 'peserta'),
            instansi: isOwner ? 'Owner & Pemilik KuickPresensi' : (options?.data?.instansi || 'Instansi Mandiri'),
            username: options?.data?.username || email.split('@')[0],
            is_active: true,
            created_at: new Date().toISOString()
          };
          users.push(newUser);
          localStorage.setItem('QP_MOCK_USERS', JSON.stringify(users));
          localStorage.setItem('QP_SESSION_USER', JSON.stringify(newUser));
          return { data: { user: newUser, session: { user: newUser } }, error: null };
        },
        async signOut() {
          localStorage.removeItem('QP_SESSION_USER');
          return { error: null };
        }
      },
      from(tableName) {
        return createMockQueryBuilder(tableName);
      },
      channel(channelName) {
        return {
          on(event, filter, callback) {
            // Pasang event listener window untuk realtime event simulation
            window.addEventListener('qp_realtime_' + event, (e) => {
              callback(e.detail);
            });
            return this;
          },
          subscribe() {
            return this;
          }
        };
      }
    };
  }

  function createMockQueryBuilder(table) {
    const keyMap = {
      'profiles': 'QP_MOCK_USERS',
      'kegiatan': 'QP_MOCK_KEGIATAN',
      'mahasiswa': 'QP_MOCK_MHS',
      'presensi': 'QP_MOCK_PRESENSI',
      'user_activities': 'QP_MOCK_LOGS'
    };

    const storageKey = keyMap[table] || ('QP_MOCK_' + table.toUpperCase());

    let records = JSON.parse(localStorage.getItem(storageKey) || '[]');
    let filters = [];
    let sorts = [];
    let limitCount = null;

    return {
      select(columns = '*') {
        return this;
      },
      eq(column, value) {
        filters.push(item => item[column] == value);
        return this;
      },
      neq(column, value) {
        filters.push(item => item[column] != value);
        return this;
      },
      in(column, values) {
        filters.push(item => values.includes(item[column]));
        return this;
      },
      order(column, { ascending = true } = {}) {
        sorts.push({ column, ascending });
        return this;
      },
      limit(n) {
        limitCount = n;
        return this;
      },
      async then(resolve) {
        let result = [...records];
        for (const f of filters) {
          result = result.filter(f);
        }
        for (const s of sorts) {
          result.sort((a, b) => {
            if (a[s.column] < b[s.column]) return s.ascending ? -1 : 1;
            if (a[s.column] > b[s.column]) return s.ascending ? 1 : -1;
            return 0;
          });
        }
        if (limitCount !== null) {
          result = result.slice(0, limitCount);
        }
        resolve({ data: result, error: null });
      },
      async single() {
        let result = [...records];
        for (const f of filters) {
          result = result.filter(f);
        }
        return { data: result[0] || null, error: result[0] ? null : { message: 'Not found' } };
      },
      async insert(newItems) {
        const items = Array.isArray(newItems) ? newItems : [newItems];
        const inserted = items.map((item, idx) => {
          const idProp = table === 'kegiatan' ? 'id_kegiatan' : (table === 'presensi' ? 'id_presensi' : 'id');
          return {
            ...item,
            [idProp]: item[idProp] || (Date.now() + idx),
            created_at: new Date().toISOString()
          };
        });
        records.push(...inserted);
        localStorage.setItem(storageKey, JSON.stringify(records));

        // Dispatch realtime event
        inserted.forEach(item => {
          window.dispatchEvent(new CustomEvent('qp_realtime_postgres_changes', {
            detail: { eventType: 'INSERT', table, new: item }
          }));
        });

        return { data: inserted, error: null };
      },
      async update(updates) {
        let updatedCount = 0;
        records = records.map(item => {
          let match = true;
          for (const f of filters) {
            if (!f(item)) { match = false; break; }
          }
          if (match) {
            updatedCount++;
            return { ...item, ...updates, updated_at: new Date().toISOString() };
          }
          return item;
        });
        localStorage.setItem(storageKey, JSON.stringify(records));
        return { data: records, count: updatedCount, error: null };
      },
      async delete() {
        records = records.filter(item => {
          let match = true;
          for (const f of filters) {
            if (!f(item)) { match = false; break; }
          }
          return !match;
        });
        localStorage.setItem(storageKey, JSON.stringify(records));
        return { data: null, error: null };
      }
    };
  }

  window.supabaseClient = client;
})();


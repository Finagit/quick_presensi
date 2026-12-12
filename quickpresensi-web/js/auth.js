/**
 * Authentication & Session Management Module
 * QuickPresensi Web
 */

const AuthModule = {
  isSuperAdmin(user) {
    if (!user) return false;
    const role = (typeof user === 'string') ? user.toLowerCase().trim() : ((user.role || '').toLowerCase().trim());
    const email = (typeof user === 'object' && user.email) ? user.email.toLowerCase().trim() : '';
    const ownerEmail = (window.CONFIG?.SUPERADMIN_EMAIL || '').toLowerCase().trim();
    const ownerList = (window.CONFIG?.SUPERADMIN_EMAILS || []).map(e => e.toLowerCase().trim());
    return role === 'super_admin' || role === 'superadmin' || (ownerEmail && email === ownerEmail) || ownerList.includes(email);
  },

  isAdmin(user) {
    if (!user) return false;
    const role = (typeof user === 'string') ? user.toLowerCase().trim() : ((user.role || '').toLowerCase().trim());
    return role === 'admin' || this.isSuperAdmin(user);
  },

  /**
   * Menentukan role aplikasi yang konsisten tanpa tertipu properti internal 'authenticated' dari GoTrue
   */
  extractAppRole(authUser, profile) {
    // 1. Prioritas Utama: Pengecekan Email terhadap window.CONFIG.SUPERADMIN_EMAIL dari config.js
    const userEmail = (authUser?.email || '').toLowerCase().trim();
    const ownerEmail = (window.CONFIG?.SUPERADMIN_EMAIL || '').toLowerCase().trim();
    const ownerList = (window.CONFIG?.SUPERADMIN_EMAILS || []).map(e => e.toLowerCase().trim());
    if (userEmail && (userEmail === ownerEmail || ownerList.includes(userEmail))) {
      return 'super_admin';
    }

    // 2. Prioritas Kedua: Kolom role dari tabel public.profiles di database
    if (profile && profile.role) {
      const pRole = (profile.role || '').toLowerCase().trim();
      if (pRole === 'superadmin' || pRole === 'super_admin') return 'super_admin';
      if (pRole === 'admin') return 'admin';
      if (pRole === 'peserta') return 'peserta';
    }

    // 3. Prioritas Ketiga: Metadata Auth Supabase (user_metadata.role)
    const metaRole = (authUser?.user_metadata?.role || '').toLowerCase().trim();
    if (metaRole === 'superadmin' || metaRole === 'super_admin') return 'super_admin';
    if (metaRole === 'admin') return 'admin';
    if (metaRole === 'peserta') return 'peserta';

    // Default aman: 'peserta'
    return 'peserta';
  },

  async getCurrentUser() {
    try {
      const cached = JSON.parse(localStorage.getItem('QP_SESSION_USER') || 'null');

      let authUser = null;
      if (window.supabaseClient && window.supabaseClient.auth && typeof window.supabaseClient.auth.getUser === 'function') {
        try {
          const timeoutPromise = new Promise((_, reject) => setTimeout(() => reject(new Error('TIMEOUT')), 2500));
          const { data } = await Promise.race([
            window.supabaseClient.auth.getUser(),
            timeoutPromise
          ]);
          authUser = data?.user || null;
        } catch (_) {}
      }

      if (!authUser) {
        // Fallback sesi cached
        return cached;
      }

      const meta = authUser.user_metadata || {};
      let profile = null;

      // Ambil profil dari database Supabase jika cepat, atau fallback ke cached/meta
      try {
        if (window.supabaseClient && window.supabaseClient.from) {
          const pTimeout = new Promise((_, reject) => setTimeout(() => reject(new Error('TIMEOUT')), 2000));
          const { data: pData } = await Promise.race([
            window.supabaseClient.from('profiles').select('*').eq('id', authUser.id).maybeSingle(),
            pTimeout
          ]);
          profile = pData;
        }
      } catch (e) {
        console.warn('Gagal membaca tabel profiles:', e);
      }

      const finalRole = this.extractAppRole(authUser, profile);
      const isSuper = finalRole === 'super_admin' || this.isSuperAdmin({ ...authUser, role: finalRole });

      // Jika profil belum ada di tabel profiles, buat otomatis tanpa memblokir
      if (!profile) {
        try {
          const profilePayload = {
            id: authUser.id,
            name: meta.name || (authUser.email ? authUser.email.split('@')[0] : 'User'),
            email: authUser.email,
            username: meta.username || (authUser.email ? authUser.email.split('@')[0] : ''),
            instansi: isSuper ? 'Owner & Pemilik QuickPresensi' : (meta.instansi || 'Instansi Mandiri'),
            role: finalRole,
            is_active: true
          };
          if (window.supabaseClient && window.supabaseClient.from) {
            try {
              await window.supabaseClient.from('profiles').insert(profilePayload);
            } catch (_) {}
          }
        } catch (_) { }
      }

      const user = {
        id: authUser.id,
        email: authUser.email,
        name: profile?.name || meta.name || cached?.name || (authUser.email ? authUser.email.split('@')[0] : 'User'),
        role: finalRole,
        instansi: isSuper ? 'Owner & Pemilik QuickPresensi' : (profile?.instansi || meta.instansi || cached?.instansi || 'Instansi Mandiri'),
        username: profile?.username || meta.username || cached?.username || (authUser.email ? authUser.email.split('@')[0] : ''),
        is_active: profile ? profile.is_active !== false : (cached ? cached.is_active !== false : true)
      };

      localStorage.setItem('QP_SESSION_USER', JSON.stringify(user));
      return user;
    } catch (e) {
      return JSON.parse(localStorage.getItem('QP_SESSION_USER') || 'null');
    }
  },

  async requireAuth(allowedRoles = []) {
    const user = await this.getCurrentUser();
    if (!user) {
      window.location.href = 'login.html';
      return null;
    }

    if (allowedRoles.length > 0) {
      const isSuper = this.isSuperAdmin(user);
      const isAdm = this.isAdmin(user);

      let isAllowed = false;
      if (isSuper) {
        // Super Admin selalu memiliki akses ke seluruh halaman dan data
        isAllowed = true;
      } else if (allowedRoles.includes('admin') && isAdm) {
        isAllowed = true;
      } else if (allowedRoles.includes(user.role)) {
        isAllowed = true;
      }

      if (!isAllowed) {
        window.location.href = 'login.html';
        return null;
      }
    }

    return user;
  },

  async login(email, password, expectedRole = 'admin') {
    try {
      // 1. Validasi awal input
      const cleanEmail = (email || '').trim();
      const cleanPass = password || '';

      if (!cleanEmail) {
        return { success: false, message: 'Alamat email wajib diisi.' };
      }
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(cleanEmail)) {
        return { success: false, message: 'Format alamat email tidak valid.' };
      }
      if (!cleanPass) {
        return { success: false, message: 'Kata sandi wajib diisi.' };
      }
      if (cleanPass.length < 6) {
        return { success: false, message: 'Kata sandi minimal 6 karakter.' };
      }

      // Bersihkan sesi lokal lama sebelum percobaan login baru
      localStorage.removeItem('QP_SESSION_USER');

      const withTimeout = (promise, ms = 2500) => {
        return Promise.race([
          promise,
          new Promise((_, reject) => setTimeout(() => reject(new Error('TIMEOUT')), ms))
        ]);
      };

      let authUser = null;
      let sessionData = null;
      let authError = null;

      // 2a. Coba Autentikasi via Supabase SDK terlebih dahulu
      if (window.supabaseClient && window.supabaseClient.auth && typeof window.supabaseClient.auth.signInWithPassword === 'function') {
        try {
          const authRes = await withTimeout(
            window.supabaseClient.auth.signInWithPassword({
              email: cleanEmail,
              password: cleanPass
            }),
            2500
          );
          if (authRes) {
            if (authRes.data && authRes.data.user) {
              authUser = authRes.data.user;
              sessionData = authRes.data;
            }
            if (authRes.error) {
              authError = authRes.error;
            }
          }
        } catch (sdkErr) {
          console.warn('Supabase SDK signIn timeout atau terkendala lock, beralih ke Direct REST Auth:', sdkErr);
        }
      }

      // 2b. Fallback Cepat: Direct Supabase Auth REST API (~200ms) jika SDK belum merespons
      if (!authUser && (!authError || (authError.message && !authError.message.toLowerCase().includes('invalid login credentials')))) {
        try {
          const restRes = await withTimeout(
            fetch(`${window.CONFIG.SUPABASE_URL}/auth/v1/token?grant_type=password`, {
              method: 'POST',
              headers: {
                'apikey': window.CONFIG.SUPABASE_ANON_KEY,
                'Content-Type': 'application/json'
              },
              body: JSON.stringify({
                email: cleanEmail,
                password: cleanPass
              })
            }),
            3000
          );
          const restJson = await restRes.json();
          if (restRes.ok && restJson && restJson.user) {
            authUser = restJson.user;
            sessionData = {
              user: restJson.user,
              session: {
                access_token: restJson.access_token,
                refresh_token: restJson.refresh_token,
                expires_in: restJson.expires_in,
                user: restJson.user
              }
            };
            authError = null;

            // Sinkronkan sesi ke Supabase Client di background
            if (window.supabaseClient && window.supabaseClient.auth && typeof window.supabaseClient.auth.setSession === 'function') {
              try {
                await window.supabaseClient.auth.setSession({
                  access_token: restJson.access_token,
                  refresh_token: restJson.refresh_token
                });
              } catch (_) {}
            }
          } else if (restJson && (restJson.error_description || restJson.msg || restJson.message)) {
            authError = { message: restJson.error_description || restJson.msg || restJson.message };
          }
        } catch (fetchErr) {
          console.warn('Direct Auth REST API gagal/timeout:', fetchErr);
        }
      }

      // Hilangkan kewajiban verifikasi email secara otomatis jika terdeteksi 'email not confirmed'
      if (authError && (authError.message || '').toLowerCase().includes('email not confirmed')) {
        try {
          if (window.supabaseClient && window.supabaseClient.rpc) {
            await window.supabaseClient.rpc('confirm_user_by_email', { user_email: cleanEmail });
          }
          const retryRes = await fetch(`${window.CONFIG.SUPABASE_URL}/auth/v1/token?grant_type=password`, {
            method: 'POST',
            headers: {
              'apikey': window.CONFIG.SUPABASE_ANON_KEY,
              'Content-Type': 'application/json'
            },
            body: JSON.stringify({ email: cleanEmail, password: cleanPass })
          });
          const retryJson = await retryRes.json();
          if (retryRes.ok && retryJson && retryJson.user) {
            authUser = retryJson.user;
            authError = null;
          }
        } catch (_) {}
      }

      if (authError && !authUser) {
        let msg = authError.message || 'Gagal masuk.';
        const lowerMsg = msg.toLowerCase();
        if (lowerMsg.includes('invalid login credentials') || lowerMsg.includes('invalid_grant')) {
          msg = 'Email atau kata sandi tidak sesuai. Pastikan email dan password sudah benar serta akun telah terdaftar.';
        } else if (lowerMsg.includes('email not confirmed')) {
          msg = 'Email akun Anda belum aktif. Silakan hubungi administrator atau coba masuk kembali.';
        } else if (lowerMsg.includes('user not found')) {
          msg = 'Akun dengan email ini belum terdaftar di sistem QuickPresensi.';
        } else if (lowerMsg.includes('too many requests') || lowerMsg.includes('rate limit')) {
          msg = 'Terlalu banyak percobaan masuk yang gagal. Silakan tunggu beberapa saat sebelum mencoba kembali.';
        } else if (lowerMsg.includes('network') || lowerMsg.includes('fetch')) {
          msg = 'Gagal terhubung ke server Supabase. Pastikan koneksi internet Anda aktif.';
        }
        return { success: false, message: msg };
      }

      if (!authUser) {
        return { success: false, message: 'Data autentikasi pengguna tidak ditemukan atau koneksi terputus.' };
      }

      const meta = authUser.user_metadata || {};

      // 3. Ambil data profil dari tabel public.profiles di database dengan timeout 2 detik
      let profile = null;
      try {
        if (window.supabaseClient && window.supabaseClient.from) {
          const { data: pData } = await withTimeout(
            window.supabaseClient
              .from('profiles')
              .select('*')
              .eq('id', authUser.id)
              .maybeSingle(),
            2000
          );
          profile = pData;
        }
      } catch (err) {
        console.warn('Gagal membaca tabel profiles atau timeout:', err);
      }

      // 4. Validasi Super Admin: Membandingkan email terhadap variabel window.CONFIG.SUPERADMIN_EMAIL
      const ownerEmail = (window.CONFIG?.SUPERADMIN_EMAIL || '').toLowerCase().trim();
      const ownerList = (window.CONFIG?.SUPERADMIN_EMAILS || []).map(e => e.toLowerCase().trim());
      const userEmail = (authUser.email || cleanEmail).toLowerCase().trim();
      const isOwner = Boolean(userEmail && (userEmail === ownerEmail || ownerList.includes(userEmail)));

      const finalRole = isOwner ? 'super_admin' : this.extractAppRole(authUser, profile);
      const isSuper = isOwner || finalRole === 'super_admin' || this.isSuperAdmin({ ...authUser, role: finalRole });
      const isAdm = isSuper || finalRole === 'admin';

      // Jika akun dinonaktifkan di database
      if (profile && profile.is_active === false) {
        try { await window.supabaseClient.auth.signOut(); } catch (_) {}
        localStorage.removeItem('QP_SESSION_USER');
        return { success: false, message: 'Akun Anda telah dinonaktifkan oleh Administrator.' };
      }

      // Sinkronkan data profil ke tabel profiles / users jika belum ada
      if (!profile || (isOwner && profile.role !== 'super_admin')) {
        const profilePayload = {
          id: authUser.id,
          name: isOwner ? (window.CONFIG.SUPERADMIN_NAME || 'Super Administrator') : (meta.name || userEmail.split('@')[0]),
          email: userEmail,
          username: meta.username || userEmail.split('@')[0],
          instansi: isSuper ? 'Owner & Pemilik QuickPresensi' : (meta.instansi || 'Instansi Mandiri'),
          role: finalRole,
          is_active: true
        };
        profile = profilePayload;
        if (window.supabaseClient && window.supabaseClient.from) {
          try {
            await window.supabaseClient.from('profiles').upsert(profilePayload);
          } catch (_) {}
        }
      }

      const user = {
        id: authUser.id,
        email: authUser.email,
        name: profile?.name || meta.name || (authUser.email ? authUser.email.split('@')[0] : 'User'),
        role: finalRole,
        instansi: isSuper ? 'Owner & Pemilik QuickPresensi' : (profile?.instansi || meta.instansi || 'Instansi Mandiri'),
        username: profile?.username || meta.username || (authUser.email ? authUser.email.split('@')[0] : ''),
        is_active: profile ? profile.is_active !== false : true
      };

      // 5. Validasi peranan pengguna: Aplikasi khusus untuk Administrator & Super Admin
      if (isSuper) {
        // Super Admin selalu memiliki akses penuh ke panel admin
        user.role = 'super_admin';
      } else if (!isAdm) {
        try { await window.supabaseClient.auth.signOut(); } catch (_) {}
        localStorage.removeItem('QP_SESSION_USER');
        return {
          success: false,
          message: 'Akses Ditolak: Aplikasi ini khusus Administrator. Peserta/Siswa dapat langsung mengisi presensi melalui scan QR Code kamera tanpa login.'
        };
      }

      // 6. Simpan sesi aktif ke localStorage
      localStorage.setItem('QP_SESSION_USER', JSON.stringify(user));
      return { success: true, user };
    } catch (err) {
      return { success: false, message: 'Terjadi kesalahan sistem saat proses masuk: ' + (err.message || err) };
    }
  },

  async register({ name, email, password, role, instansi, username }) {
    try {
      const cleanEmail = (email || '').trim().toLowerCase();
      const ownerEmail = (window.CONFIG?.SUPERADMIN_EMAIL || '').toLowerCase().trim();
      const ownerList = (window.CONFIG?.SUPERADMIN_EMAILS || []).map(e => e.toLowerCase().trim());
      const isOwner = Boolean(cleanEmail && (cleanEmail === ownerEmail || ownerList.includes(cleanEmail)));
      const finalRole = isOwner ? 'superadmin' : (role || 'peserta');
      const finalInstansi = isOwner ? 'Owner & Pemilik KuickPresensi' : (instansi || 'Instansi Mandiri');
      const finalName = isOwner ? window.CONFIG.SUPERADMIN_NAME : (name || '').trim();

      const { data, error } = await window.supabaseClient.auth.signUp({
        email: cleanEmail,
        password: password,
        options: {
          data: {
            name: finalName,
            role: finalRole,
            instansi: finalInstansi,
            username: username || cleanEmail.split('@')[0]
          }
        }
      });

      if (error) {
        return { success: false, message: error.message };
      }

      const user = data?.user;
      if (user) {
        // Otomatis aktifkan akun di Supabase Auth (hilangkan kewajiban verifikasi email)
        try {
          await window.supabaseClient.rpc('confirm_user_by_email', { user_email: cleanEmail });
        } catch (_) {}

        // Sinkronisasi Profil: Otomatis simpan role dan data pengguna ke tabel profiles / users
        const profilePayload = {
          id: user.id,
          name: finalName,
          email: cleanEmail,
          username: username || cleanEmail.split('@')[0],
          instansi: finalInstansi,
          role: finalRole === 'superadmin' ? 'super_admin' : finalRole,
          is_active: true
        };

        try {
          await window.supabaseClient.from('profiles').upsert(profilePayload);
        } catch (eProfile) {
          try {
            await window.supabaseClient.from('users').upsert(profilePayload);
          } catch (_) {}
        }
      }

      // Pastikan pengguna TIDAK langsung masuk otomatis setelah registrasi.
      // Sign out dan bersihkan sesi aplikasi agar pengguna melakukan login manual.
      try {
        await window.supabaseClient.auth.signOut();
      } catch (_) { }
      localStorage.removeItem('QP_SESSION_USER');

      return {
        success: true,
        message: 'Pendaftaran berhasil! Silakan login menggunakan akun yang baru dibuat.'
      };
    } catch (err) {
      return { success: false, message: 'Gagal mendaftar: ' + err.message };
    }
  },

  async logout() {
    try {
      await window.supabaseClient.auth.signOut();
    } catch (_) { }
    localStorage.removeItem('QP_SESSION_USER');
    window.location.href = 'login.html?action=login&logout=1';
  },

  initProfileDropdown(user) {
    if (!user) return;

    // Update avatar and labels in sidebar and topbar
    const initials = user.name ? user.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase() : 'U';

    document.querySelectorAll('.user-name-display').forEach(el => el.textContent = user.name);
    document.querySelectorAll('.user-role-display').forEach(el => {
      el.textContent = this.isSuperAdmin(user) ? 'Super Administrator' : (user.role === 'admin' ? 'Administrator Sistem' : 'Peserta');
    });
    document.querySelectorAll('.user-initials-display').forEach(el => el.textContent = initials);
    document.querySelectorAll('.user-email-display').forEach(el => el.textContent = user.email);

    const btnProfile = document.getElementById('btnAdminProfileDropdown');
    const dropdownMenu = document.getElementById('adminProfileDropdownMenu');
    const arrowIcon = document.getElementById('profileDropdownArrow');

    if (btnProfile && dropdownMenu) {
      btnProfile.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = !dropdownMenu.classList.contains('hidden');
        if (isOpen) {
          dropdownMenu.classList.add('hidden');
          if (arrowIcon) arrowIcon.classList.remove('rotate-180');
        } else {
          dropdownMenu.classList.remove('hidden');
          if (arrowIcon) arrowIcon.classList.add('rotate-180');
        }
      });

      document.addEventListener('click', (e) => {
        if (!btnProfile.contains(e.target) && !dropdownMenu.contains(e.target)) {
          dropdownMenu.classList.add('hidden');
          if (arrowIcon) arrowIcon.classList.remove('rotate-180');
        }
      });
    }
  }
};

window.AuthModule = AuthModule;


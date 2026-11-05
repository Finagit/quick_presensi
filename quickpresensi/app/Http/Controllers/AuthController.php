<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login form.
     */
    public function showLoginForm()
    {
        // Jika pengguna sudah login, arahkan langsung ke halaman sesuai rolenya
        if (Auth::check()) {
            return Auth::user()->role === 'admin' 
                ? redirect()->route('kegiatan.index')
                : redirect()->route('scanner.index');
        }

        return response()
            ->view('login')
            ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
    }

    /**
     * Menampilkan formulir pendaftaran akun baru (Register).
     */
    public function showRegisterForm()
    {
        // Jika pengguna sudah login, arahkan langsung ke halaman sesuai rolenya
        if (Auth::check()) {
            return Auth::user()->role === 'admin' 
                ? redirect()->route('kegiatan.index')
                : redirect()->route('scanner.index');
        }

        return view('register');
    }

    /**
     * Memproses autentikasi login pengguna dengan sesi permanen (Remember Me = true).
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'login_role' => 'nullable|in:admin,peserta',
        ]);

        $credentials = $request->only('email', 'password');

        // Wajib gunakan remember = true agar sesi login permanen di browser pengguna
        $remember = true;

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Pengecekan kecocokan role akun dengan tab login yang dipilih
            $selectedRole = $request->input('login_role');
            if ($selectedRole) {
                // Super Admin selalu memiliki akses penuh dan diarahkan ke panel admin
                $isAllowed = $user->isSuperAdmin() 
                    || ($selectedRole === 'admin' && $user->isAdmin()) 
                    || ($user->role === $selectedRole);

                if (!$isAllowed) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return back()->withErrors([
                        'login_role' => 'Akses ditolak: Anda tidak memiliki izin untuk masuk ke panel ini.',
                    ])->withInput($request->only('email', 'login_role'));
                }
            }

            $request->session()->regenerate();

            // Catat waktu login & aktivitas otomatis
            $user->timestamps = false;
            $user->last_login_at = now();
            $user->last_active_at = now();
            $user->is_active = true;
            $user->save();
            $user->timestamps = true;

            UserActivity::create([
                'user_id' => $user->id,
                'activity_type' => 'login',
                'description' => 'Login berhasil sebagai ' . ucfirst($user->role),
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 255),
            ]);

            // Arahkan ke jalur masing-masing berdasarkan hak akses role
            if ($user->isAdmin()) {
                return redirect()->intended(route('dashboard'));
            }

            return redirect()->intended(route('scanner.index'));
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
        ])->withInput($request->only('email', 'login_role'));
    }

    /**
     * Memproses logout pengguna dan membersihkan sesi.
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            UserActivity::create([
                'user_id' => Auth::id(),
                'activity_type' => 'logout',
                'description' => 'Logout dari sesi aplikasi',
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 255),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('status', 'Anda telah berhasil logout.')
            ->withHeaders([
                'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => 'Sun, 02 Jan 1990 00:00:00 GMT',
            ]);
    }

    /**
     * Memproses registrasi pengguna baru dengan role pilihan (Admin / Peserta).
     */
    public function register(Request $request)
    {
        if ($request->input('role') === 'superadmin') {
            abort(403, 'Akses Ditolak: Registrasi sebagai Super Admin dilarang.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'nullable|in:admin,peserta',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar. Silakan gunakan email lain atau langsung masuk.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
        ]);

        $role = $request->input('role', 'peserta');

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'instansi' => $role === 'admin' ? 'Penyelenggara / Admin' : 'Peserta Umum',
            'last_active_at' => now(),
            'is_active' => true,
        ]);

        UserActivity::create([
            'user_id' => $user->id,
            'activity_type' => 'register',
            'description' => 'Pendaftaran akun baru sebagai ' . ucfirst($role),
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 255),
        ]);

        return redirect()->route('login')->with('status', 'Silakan login dengan akun Anda');
    }

    /**
     * Memperbarui profil dan nama instansi user yang sedang login.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        if ($request->input('role') === 'superadmin') {
            abort(403, 'Akses Ditolak: Registrasi sebagai Super Admin dilarang.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'instansi' => 'nullable|string|max:150',
        ]);

        $user->update([
            'name' => $validated['name'],
            'instansi' => $validated['instansi'] ?? 'Organisasi Umum',
        ]);

        return back()->with('success', 'Profil dan nama instansi berhasil diperbarui.');
    }
}


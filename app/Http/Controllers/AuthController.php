<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan formulir login terpadu (User / Mahasiswa & Pengelola Lab).
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi login menggunakan Username atau Email.
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'login'    => ['required_without:email', 'nullable', 'string'],
            'email'    => ['required_without:login', 'nullable', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required_without' => 'Username atau email wajib diisi.',
            'password.required'      => 'Kata sandi wajib diisi.',
        ]);

        $loginInput = trim((string) ($request->input('login') ?: $request->input('email')));
        $remember   = $request->boolean('remember');

        $authenticated = false;
        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $authenticated = Auth::attempt(['email' => $loginInput, 'password' => $request->password], $remember);
        }

        if (!$authenticated) {
            $authenticated = Auth::attempt(['username' => $loginInput, 'password' => $request->password], $remember);
        }

        if ($authenticated) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (in_array($user->role, ['superadmin', 'admin'])) {
                $intended = $request->session()->pull('url.intended');
                if ($intended && str_contains($intended, '/admin')) {
                    return redirect($intended)->with('success', 'Selamat datang kembali, ' . $user->name);
                }

                return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, ' . $user->name);
            }

            $intended = $request->session()->pull('url.intended');
            if ($intended && !str_contains($intended, '/admin')) {
                return redirect($intended)->with('success', 'Selamat datang, ' . $user->name);
            }

            return redirect()->route('home')->with('success', 'Selamat datang, ' . $user->name);
        }

        return back()->withErrors([
            'login' => 'Username/email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('login', 'email');
    }

    /**
     * Tampilkan formulir pendaftaran akun mahasiswa/user.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Proses pendaftaran akun pengguna baru (Nama, NIM, Username, Password).
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'nim_nip'  => ['required', 'string', 'max:30'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email'    => ['nullable', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_telp'  => ['nullable', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique'     => 'Username tersebut sudah digunakan. Silakan pilih username lain.',
            'password.min'        => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'  => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'nim_nip'  => $validated['nim_nip'],
            'username' => strtolower($validated['username']),
            'email'    => $validated['email'] ?? null,
            'no_telp'  => $validated['no_telp'] ?? null,
            'role'     => 'user',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        return redirect()->route('home')->with('success', 'Pendaftaran akun berhasil! Selamat datang di Portal Lab SI UTM.');
    }

    /**
     * Tampilkan halaman pengaturan akun / profil user.
     */
    public function showProfile(): View
    {
        return view('auth.profile', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Simpan perubahan pengaturan akun user.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'nim_nip'  => ['required', 'string', 'max:30'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:users,username,' . $user->id],
            'email'    => ['nullable', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'no_telp'  => ['nullable', 'string', 'max:25'],
            'avatar'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user->name     = $validated['name'];
        $user->nim_nip  = $validated['nim_nip'];
        $user->username = strtolower($validated['username']);
        $user->email    = $validated['email'] ?? $user->email;
        $user->no_telp  = $validated['no_telp'] ?? null;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $avatarPath = MediaStorage::store($file, 'avatars', 'public', $filename);
            if (!$avatarPath) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto profil ke storage server. Pastikan Supabase Storage (AWS_*) aktif di environment production.');
            }
            MediaStorage::delete($user->avatar);
            $user->avatar = $avatarPath;
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('success', 'Pengaturan akun Anda berhasil diperbarui.');
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}


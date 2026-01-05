<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show login page for admin and user.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login for both admin and user.
     */
    public function login(Request $request): RedirectResponse
    {
        $tipe_login = $request->input('tipe_login');

        if ($tipe_login === 'admin') {
            return $this->loginAdmin($request);
        } else {
            return $this->loginPasien($request);
        }
    }

    /**
     * Login Admin
     */
    private function loginAdmin(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return redirect()->back()->withErrors([
                'email' => 'Email atau password salah',
            ])->withInput();
        }

        session(['admin_id' => $user->id, 'admin_name' => $user->name]);
        return redirect()->route('dashboard');
    }

    /**
     * Login Pasien
     */
    private function loginPasien(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return redirect()->back()->withErrors([
                'email' => 'Email atau password salah',
            ])->withInput();
        }

        session(['pasien_id' => $user->id, 'pasien_name' => $user->name]);
        return redirect()->route('user.dashboard');
    }

    /**
     * Logout
     */
    public function logout(Request $request): RedirectResponse
    {
        session()->forget(['admin_id', 'admin_name', 'pasien_id', 'pasien_name']);
        return redirect('/')->with('success', 'Anda berhasil logout');
    }

    /**
     * Show register page for pasien.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Register User
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Generate unique no_rm (RM20250001, RM20250002, etc.)
        $latestPasien = Pasien::orderBy('id', 'desc')->first();
        $nextNo = ($latestPasien ? $latestPasien->id : 0) + 1;
        $noRm = 'RM' . date('Y') . str_pad($nextNo, 4, '0', STR_PAD_LEFT);

        // Create Pasien record for the user
        Pasien::create([
            'user_id' => $user->id,
            'nama_pasien' => $validated['name'],
            'no_rm' => $noRm,
            'jenis_kelamin' => 'Laki-laki', // Default value
            'tanggal_lahir' => now()->subYears(20), // Default age 20 years
        ]);

        // Auto-login setelah registrasi
        session(['pasien_id' => $user->id, 'pasien_name' => $user->name]);

        return redirect()->route('user.dashboard')->with('success', 'Selamat datang, ' . $user->name . '! Registrasi berhasil.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class UserDashboardController extends Controller
{
    /**
     * Display the user dashboard.
     */
    public function index(): View
    {
        $userId = session('pasien_id');
        
        // Find pasien by user_id
        $pasien = Pasien::where('user_id', $userId)->first();
        
        if (!$pasien) {
            $riwayatMedis = collect();
            $totalKunjungan = 0;
            $kunjunganTerakhir = null;
            $upcomingJadwals = collect();
        } else {
            $riwayatMedis = $pasien->riwayatMedis()
                ->with(['dokter', 'poli'])
                ->orderBy('tanggal_kunjungan', 'desc')
                ->limit(5)
                ->get();
            
            $totalKunjungan = $pasien->riwayatMedis()->count();
            $kunjunganTerakhir = $pasien->riwayatMedis()
                ->orderBy('tanggal_kunjungan', 'desc')
                ->first();
            // Upcoming jadwals (future or today)
            $upcomingJadwals = $pasien->jadwals()
                ->with(['poli', 'dokter'])
                ->whereDate('tanggal_kunjungan', '>=', now()->toDateString())
                ->orderBy('tanggal_kunjungan', 'asc')
                ->orderBy('jam_kunjungan', 'asc')
                ->limit(5)
                ->get();
        }

        return view('user.dashboard', [
            'pasien' => $pasien,
            'riwayatMedis' => $riwayatMedis,
            'totalKunjungan' => $totalKunjungan,
            'kunjunganTerakhir' => $kunjunganTerakhir,
            'upcomingJadwals' => $upcomingJadwals ?? collect(),
        ]);
    }

    /**
     * Display user profile.
     */
    public function profile(): View
    {
        $userId = session('pasien_id');
        $pasien = Pasien::where('user_id', $userId)->first();

        if (!$pasien) {
            return view('user.profile', [
                'pasien' => null,
                'error' => 'Data pasien tidak ditemukan. Silakan hubungi administrator.'
            ]);
        }

        // Get jadwal terbaru
        $jadwalTerbaru = $pasien->jadwals()
            ->with(['poli', 'dokter'])
            ->orderBy('tanggal_kunjungan', 'desc')
            ->limit(3)
            ->get();

        return view('user.profile', [
            'pasien' => $pasien,
            'jadwalTerbaru' => $jadwalTerbaru,
        ]);
    }

    /**
     * Update user profile.
     */
    public function updateProfile(Request $request, Pasien $pasien): RedirectResponse
    {
        // Check if user owns this pasien data
        if ($pasien->user_id !== session('pasien_id')) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah data ini');
        }

        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date|before:today',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
        ], [
            'nama_pasien.required' => 'Nama pasien harus diisi',
            'jenis_kelamin.required' => 'Jenis kelamin harus dipilih',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
            'no_telepon.max' => 'No. telepon maksimal 20 karakter',
            'alamat.max' => 'Alamat maksimal 500 karakter',
        ]);

        $pasien->update($validated);

        return redirect()->route('user.profile')->with('success', 'Profil berhasil diperbarui');
    }
}

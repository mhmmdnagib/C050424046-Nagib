<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\RiwayatMedis;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View
    {
        $totalDokter = Dokter::count();
        $totalPasien = Pasien::count();
        $totalPoli = Poli::count();
        $totalKunjungan = RiwayatMedis::count();

        $kunjunganHariIni = RiwayatMedis::whereDate('tanggal_kunjungan', today())
            ->count();

        $riwayatTerbaru = RiwayatMedis::with(['pasien', 'dokter', 'poli'])
            ->orderBy('tanggal_kunjungan', 'desc')
            ->limit(10)
            ->get();

        $poliTerpopuler = Poli::withCount('riwayatMedis')
            ->orderBy('riwayat_medis_count', 'desc')
            ->limit(5)
            ->get();

        $dokterTeratas = Dokter::withCount('riwayatMedis')
            ->orderBy('riwayat_medis_count', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', [
            'totalDokter' => $totalDokter,
            'totalPasien' => $totalPasien,
            'totalPoli' => $totalPoli,
            'totalKunjungan' => $totalKunjungan,
            'kunjunganHariIni' => $kunjunganHariIni,
            'riwayatTerbaru' => $riwayatTerbaru,
            'poliTerpopuler' => $poliTerpopuler,
            'dokterTeratas' => $dokterTeratas,
        ]);
    }
}

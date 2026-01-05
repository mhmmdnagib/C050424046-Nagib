<?php

namespace App\Http\Controllers;

use App\Models\RiwayatMedis;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RiwayatMedisController extends Controller
{
    /**
     * Display a listing of riwayat medis.
     */
    public function index(): View
    {
        $riwayats = RiwayatMedis::with(['pasien', 'dokter', 'poli'])->paginate(10);
        return view('admin.riwayat-medis.index', ['riwayats' => $riwayats]);
    }

    /**
     * Show the form for creating a new riwayat medis.
     */
    public function create(): View
    {
        $pasiens = Pasien::all();
        $dokters = Dokter::all();
        $polis = Poli::all();
        return view('admin.riwayat-medis.create', [
            'pasiens' => $pasiens,
            'dokters' => $dokters,
            'polis' => $polis,
        ]);
    }

    /**
     * Store a newly created riwayat medis in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // normalize datetime-local input (e.g. 2025-12-28T16:32) to ensure consistent validation
        if ($request->has('tanggal_kunjungan')) {
            $request->merge(['tanggal_kunjungan' => str_replace('T', ' ', $request->input('tanggal_kunjungan'))]);
        }

        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'dokter_id' => 'required|exists:dokters,id',
            'poli_id' => 'required|exists:polis,id',
            // accept `datetime-local` format (Y-m-d\TH:i) as well as normalized Y-m-d H:i
            'tanggal_kunjungan' => ['required', 'regex:/^\d{4}-\d{2}-\d{2}[T ]\d{2}:\d{2}$/'],
            'keluhan' => 'required|string',
            'diagnosis' => 'nullable|string',
            'resep' => 'nullable|string',
            'catatan' => 'nullable|string',
            'tekanan_darah' => 'nullable|string',
            'suhu_tubuh' => 'nullable|numeric',
            'berat_badan' => 'nullable|numeric',
            'tinggi_badan' => 'nullable|numeric',
        ]);

        RiwayatMedis::create($validated);

        return redirect()->route('riwayat-medis.index')->with('success', 'Riwayat medis berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified riwayat medis.
     */
    public function edit(RiwayatMedis $riwayat_medi): View
    {
        $pasiens = Pasien::all();
        $dokters = Dokter::all();
        $polis = Poli::all();
        return view('admin.riwayat-medis.edit', [
            'riwayat' => $riwayat_medi,
            'pasiens' => $pasiens,
            'dokters' => $dokters,
            'polis' => $polis,
        ]);
    }

    /**
     * Update the specified riwayat medis in storage.
     */
    public function update(Request $request, RiwayatMedis $riwayat_medi): RedirectResponse
    {
        // normalize datetime-local input before validation
        if ($request->has('tanggal_kunjungan')) {
            $request->merge(['tanggal_kunjungan' => str_replace('T', ' ', $request->input('tanggal_kunjungan'))]);
        }

        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'dokter_id' => 'required|exists:dokters,id',
            'poli_id' => 'required|exists:polis,id',
            'tanggal_kunjungan' => ['required', 'regex:/^\d{4}-\d{2}-\d{2}[T ]\d{2}:\d{2}$/'],
            'keluhan' => 'required|string',
            'diagnosis' => 'nullable|string',
            'resep' => 'nullable|string',
            'catatan' => 'nullable|string',
            'tekanan_darah' => 'nullable|string',
            'suhu_tubuh' => 'nullable|numeric',
            'berat_badan' => 'nullable|numeric',
            'tinggi_badan' => 'nullable|numeric',
        ]);

        $riwayat_medi->update($validated);

        return redirect()->route('riwayat-medis.index')->with('success', 'Riwayat medis berhasil diperbarui');
    }

    /**
     * Remove the specified riwayat medis from storage.
     */
    public function destroy(RiwayatMedis $riwayat_medi): RedirectResponse
    {
        $riwayat_medi->delete();
        return redirect()->route('riwayat-medis.index')->with('success', 'Riwayat medis berhasil dihapus');
    }

    /**
     * Duplicate an existing riwayat medis record.
     */
    public function duplicate(RiwayatMedis $riwayat_medi): RedirectResponse
    {
        $data = $riwayat_medi->toArray();
        unset($data['id']);
        if (isset($data['tanggal_kunjungan'])) {
            // make a copy with slight time offset to avoid exact duplicate timestamp
            $data['tanggal_kunjungan'] = now();
        }

        $new = RiwayatMedis::create($data);

        return redirect()->route('riwayat-medis.index')->with('success', 'Riwayat medis berhasil disalin');
    }
}

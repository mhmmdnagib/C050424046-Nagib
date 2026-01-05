<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Poli;
use App\Models\Dokter;
use App\Models\Pasien;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Access\AuthorizationException;

class JadwalController extends Controller
{
    /**
     * Display user's appointment schedules.
     */
    public function index(): View
    {
        $userId = session('pasien_id');
        
        $jadwals = Jadwal::where('user_id', $userId)
            ->with(['poli', 'dokter'])
            ->orderBy('tanggal_kunjungan', 'desc')
            ->paginate(10);

        return view('user.jadwal.index', [
            'jadwals' => $jadwals,
        ]);
    }

    /**
     * Show the form for creating a new appointment.
     */
    public function create(): View
    {
        $polis = Poli::all();
        $dokters = Dokter::all();
        $minDate = Carbon::today()->format('Y-m-d');
        $maxDate = Carbon::today()->addDays(30)->format('Y-m-d');
        $defaultDate = Carbon::tomorrow()->format('Y-m-d');

        return view('user.jadwal.create', [
            'polis' => $polis,
            'dokters' => $dokters,
            'minDate' => $minDate,
            'maxDate' => $maxDate,
            'defaultDate' => $defaultDate,
        ]);
    }

    /**
     * Store a newly created appointment.
     */
    public function store(Request $request): RedirectResponse
    {
        $minTanggal = Carbon::today();
        $maxTanggal = Carbon::today()->addDays(30);
        
        $validated = $request->validate([
            'poli_id' => 'required|exists:polis,id',
            'dokter_id' => 'nullable|exists:dokters,id',
            'tanggal_kunjungan' => 'required|date|after_or_equal:today|before_or_equal:' . $maxTanggal->format('Y-m-d'),
            'jam_kunjungan' => 'nullable|date_format:H:i',
            'keluhan' => 'required|string|min:10|max:500',
        ], [
            'poli_id.required' => 'Poli harus dipilih',
            'poli_id.exists' => 'Poli tidak valid',
            'dokter_id.exists' => 'Dokter tidak valid',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan harus diisi',
            'tanggal_kunjungan.date' => 'Format tanggal tidak valid',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan harus hari ini atau lebih (minimal ' . $minTanggal->format('d-m-Y') . ')',
            'tanggal_kunjungan.before_or_equal' => 'Tanggal tidak boleh lebih dari 30 hari ke depan (maksimal ' . $maxTanggal->format('d-m-Y') . ')',
            'jam_kunjungan.date_format' => 'Format jam tidak valid (HH:MM)',
            'keluhan.required' => 'Keluhan harus diisi',
            'keluhan.min' => 'Keluhan minimal 10 karakter',
            'keluhan.max' => 'Keluhan maksimal 500 karakter',
        ]);

        // Pilih dokter & jam otomatis jika tidak dipilih user
        $autoDokter = $this->suggestDoctorForDate($validated['poli_id'], $validated['tanggal_kunjungan']);
        $dokterId = $validated['dokter_id'] ?? ($autoDokter['dokter'] ? $autoDokter['dokter']->id : null);
        $dokter = $dokterId ? Dokter::find($dokterId) : null;

        if (!$dokter) {
            return redirect()->back()->withErrors([
                'dokter_id' => 'Dokter tidak tersedia untuk tanggal tersebut'
            ])->withInput();
        }

        // Hitung nomor antrian & jam otomatis berbasis slot 25 menit
        $antrianData = Jadwal::generateNomorAntrian(
            $validated['tanggal_kunjungan'],
            $validated['poli_id'],
            $dokterId
        );

        $jamKunjungan = $this->computeJamKunjungan($dokter, $validated['tanggal_kunjungan'], $antrianData['urutan']);
        if (!$jamKunjungan) {
            return redirect()->back()->withErrors([
                'jam_kunjungan' => 'Jam kunjungan sudah penuh untuk dokter ini pada tanggal tersebut'
            ])->withInput();
        }

        $jadwal = Jadwal::create([
            'user_id' => session('pasien_id'),
            'poli_id' => $validated['poli_id'],
            'dokter_id' => $dokterId,
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
            'jam_kunjungan' => $jamKunjungan,
            'keluhan' => $validated['keluhan'],
            'status' => 'pending',
            'nomor_antrian' => $antrianData['nomor'],
            'urutan_antrian' => $antrianData['urutan'],
        ]);

        return redirect()->route('user.jadwal.antrian', $jadwal->id)
            ->with('success', 'Jadwal berobat berhasil dibuat! Nomor antrian Anda: ' . $antrianData['nomor']);
    }

    /**
     * Show the form for editing an appointment.
     */
    public function edit(Jadwal $jadwal): View
    {
        try {
            $this->authorize('update', $jadwal);
        } catch (AuthorizationException $e) {
            if ($jadwal->user_id !== session('pasien_id')) {
                throw $e;
            }
        }

        // Only allow editing if pending
        if ($jadwal->status !== 'pending') {
            return abort(403, 'Hanya jadwal dengan status pending yang dapat diedit');
        }

        $polis = Poli::all();
        $dokters = Dokter::all();
        $minDate = Carbon::today()->format('Y-m-d');
        $maxDate = Carbon::today()->addDays(30)->format('Y-m-d');

        return view('user.jadwal.edit', [
            'jadwal' => $jadwal,
            'polis' => $polis,
            'dokters' => $dokters,
            'minDate' => $minDate,
            'maxDate' => $maxDate,
        ]);
    }

    /**
     * Show queue number confirmation page.
     */
    public function showAntrian(Jadwal $jadwal): View
    {
        // Check if user owns this jadwal
        if ($jadwal->user_id !== session('pasien_id')) {
            abort(403, 'Anda tidak memiliki akses untuk melihat data ini');
        }

        $jadwal->load(['poli', 'dokter']);
        
        // Get user's pasien data
        $pasien = Pasien::where('user_id', session('pasien_id'))->first();

        // Generate barcode for queue number
        $generator = new \Picqer\Barcode\BarcodeGeneratorHTML();
        $barcode = $generator->getBarcode($jadwal->nomor_antrian, $generator::TYPE_CODE_128);

        return view('user.jadwal.antrian', [
            'jadwal' => $jadwal,
            'pasien' => $pasien,
            'barcode' => $barcode,
        ]);
    }

    /**
     * Update an appointment.
     */
    public function update(Request $request, Jadwal $jadwal): RedirectResponse
    {
        try {
            $this->authorize('update', $jadwal);
        } catch (AuthorizationException $e) {
            if ($jadwal->user_id !== session('pasien_id')) {
                throw $e;
            }
        }

        if ($jadwal->status !== 'pending') {
            return abort(403, 'Hanya jadwal dengan status pending yang dapat diubah');
        }

        $minTanggal = Carbon::today();
        $maxTanggal = Carbon::today()->addDays(30);
        
        $validated = $request->validate([
            'poli_id' => 'required|exists:polis,id',
            'dokter_id' => 'nullable|exists:dokters,id',
            'tanggal_kunjungan' => 'required|date|after_or_equal:today|before_or_equal:' . $maxTanggal->format('Y-m-d'),
            'jam_kunjungan' => 'required|date_format:H:i',
            'keluhan' => 'required|string|min:10|max:500',
        ], [
            'poli_id.required' => 'Poli harus dipilih',
            'poli_id.exists' => 'Poli tidak valid',
            'dokter_id.exists' => 'Dokter tidak valid',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan harus diisi',
            'tanggal_kunjungan.date' => 'Format tanggal tidak valid',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan harus hari ini atau lebih (minimal ' . $minTanggal->format('d-m-Y') . ')',
            'tanggal_kunjungan.before_or_equal' => 'Tanggal tidak boleh lebih dari 30 hari ke depan (maksimal ' . $maxTanggal->format('d-m-Y') . ')',
            'jam_kunjungan.required' => 'Jam kunjungan harus diisi',
            'jam_kunjungan.date_format' => 'Format jam tidak valid (HH:MM)',
            'keluhan.required' => 'Keluhan harus diisi',
            'keluhan.min' => 'Keluhan minimal 10 karakter',
            'keluhan.max' => 'Keluhan maksimal 500 karakter',
        ]);

        $jadwal->update([
            'poli_id' => $validated['poli_id'],
            'dokter_id' => $validated['dokter_id'] ?? null,
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
            'jam_kunjungan' => $validated['jam_kunjungan'],
            'keluhan' => $validated['keluhan'],
        ]);

        return redirect()->route('user.jadwal.index')
            ->with('success', 'Jadwal berobat berhasil diperbarui!');
    }

    /**
     * Delete an appointment.
     */
    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        try {
            $this->authorize('delete', $jadwal);
        } catch (AuthorizationException $e) {
            if ($jadwal->user_id !== session('pasien_id')) {
                throw $e;
            }
        }

        if ($jadwal->status !== 'pending') {
            return abort(403, 'Hanya jadwal dengan status pending yang dapat dibatalkan');
        }

        $jadwal->delete();

        return redirect()->route('user.jadwal.index')
            ->with('success', 'Jadwal berobat berhasil dibatalkan!');
    }

    /**
     * Get dokters for selected poli (AJAX).
     */
    public function getDoktersByPoli(Request $request)
    {
        $poliId = $request->input('poli_id');
        
        $dokters = Dokter::where('poli_id', $poliId)->get();

        return response()->json($dokters);
    }

    /**
     * Get jam kerja untuk selected dokter (AJAX).
     */
    public function getJamByDokter(Request $request)
    {
        $dokterId = $request->input('dokter_id');
        
        $dokter = Dokter::find($dokterId);

        if ($dokter) {
            return response()->json([
                'jam_mulai' => $dokter->jam_mulai,
                'jam_akhir' => $dokter->jam_akhir,
            ]);
        }

        return response()->json(['error' => 'Dokter tidak ditemukan'], 404);
    }

    /**
     * Get dokter jaga & jam otomatis berdasarkan poli dan tanggal (AJAX).
     */
    public function getDokterOtomatis(Request $request)
    {
        $poliId = $request->input('poli_id');
        $tanggal = $request->input('tanggal_kunjungan');

        if (!$poliId || !$tanggal) {
            return response()->json(['error' => 'Data tidak lengkap'], 422);
        }

        $suggestion = $this->suggestDoctorForDate($poliId, $tanggal);

        if (!$suggestion['dokter']) {
            return response()->json(['error' => 'Dokter tidak tersedia untuk poli ini'], 404);
        }

        $antrianData = Jadwal::generateNomorAntrian($tanggal, $poliId, $suggestion['dokter']->id);
        $jamAuto = $this->computeJamKunjungan($suggestion['dokter'], $tanggal, $antrianData['urutan']);

        return response()->json([
            'dokter_id' => $suggestion['dokter']->id,
            'dokter_nama' => $suggestion['dokter']->nama_dokter,
            'jam_mulai' => $suggestion['dokter']->jam_mulai,
            'jam_akhir' => $suggestion['dokter']->jam_akhir,
            'jam_otomatis' => $jamAuto,
            'urutan_antrian' => $antrianData['urutan'],
        ]);
    }

    /**
     * Pilih dokter jaga berdasarkan hari dalam minggu dan poli.
     */
    private function suggestDoctorForDate(int $poliId, string $tanggal): array
    {
        $dokters = Dokter::where('poli_id', $poliId)
            ->orderBy('id')
            ->get();

        if ($dokters->isEmpty()) {
            return ['dokter' => null];
        }

        $dayIndex = Carbon::parse($tanggal)->dayOfWeekIso - 1; // 0 = Senin
        $dokter = $dokters[$dayIndex % $dokters->count()];

        return ['dokter' => $dokter];
    }

    /**
     * Hitung jam kunjungan berdasarkan antrian (slot 25 menit per dokter per hari).
     */
    private function computeJamKunjungan(Dokter $dokter, string $tanggal, int $urutan): ?string
    {
        $start = Carbon::createFromFormat('H:i', $dokter->jam_mulai);
        $end = Carbon::createFromFormat('H:i', $dokter->jam_akhir);

        $slotStart = (clone $start)->addMinutes(25 * ($urutan - 1));

        if ($slotStart->gt($end)) {
            return null; // penuh
        }

        return $slotStart->format('H:i');
    }
}

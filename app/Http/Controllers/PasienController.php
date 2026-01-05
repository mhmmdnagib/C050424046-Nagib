<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Services\ActivityLogger;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    /**
     * Display a listing of pasiens.
     */
    public function index(): View
    {
        $pasiens = Pasien::with([
            'riwayatMedis' => function ($query) {
                $query->latest('tanggal_kunjungan')->take(1)->with(['poli', 'dokter']);
            },
        ])->paginate(10);
        return view('admin.pasien.index', ['pasiens' => $pasiens]);
    }

    /**
     * Show the form for creating a new pasien.
     */
    public function create(): View
    {
        return view('admin.pasien.create');
    }

    /**
     * Store a newly created pasien in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_rm' => 'required|string|unique:pasiens',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'no_telepon' => 'nullable|string',
            'alamat' => 'nullable|string',
            'nama_ibu' => 'nullable|string',
        ]);

        $pasien = Pasien::create($validated);

        $dataBaru = 'ID=' . $pasien->id . ', Nama=' . ($pasien->nama_pasien ?? '') . ', NIK=' . ($pasien->nik ?? $pasien->no_rm ?? '');
        ActivityLogger::log('pasien', 'INSERT', null, $dataBaru, $pasien->id);

        return redirect()->route('pasien.index')->with('success', 'Pasien berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified pasien.
     */
    public function edit(Pasien $pasien): View
    {
        return view('admin.pasien.edit', ['pasien' => $pasien]);
    }

    /**
     * Update the specified pasien in storage.
     */
    public function update(Request $request, Pasien $pasien): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_rm' => 'required|string|unique:pasiens,no_rm,' . $pasien->id,
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'no_telepon' => 'nullable|string',
            'alamat' => 'nullable|string',
            'nama_ibu' => 'nullable|string',
        ]);

        $old = $pasien->getOriginal();
        $pasien->update($validated);
        $pasien->refresh();

        $dataLama = $old;
        $dataBaru = $pasien->toArray();
        ActivityLogger::log('pasien', 'UPDATE', $dataLama, $dataBaru, $pasien->id);

        return redirect()->route('pasien.index')->with('success', 'Pasien berhasil diperbarui');
    }

    /**
     * Remove the specified pasien from storage.
     */
    public function destroy(Pasien $pasien): RedirectResponse
    {
        $dataLama = $pasien->toArray();
        $id = $pasien->id;
        $pasien->delete();

        ActivityLogger::log('pasien', 'DELETE', $dataLama, null, $id);

        return redirect()->route('pasien.index')->with('success', 'Pasien berhasil dihapus');
    }

    /**
     * Duplicate an existing pasien record.
     */
    public function duplicate(Pasien $pasien): RedirectResponse
    {
        $data = $pasien->toArray();
        unset($data['id']);
        if (isset($data['no_rm'])) {
            $data['no_rm'] = $data['no_rm'] . '-COPY';
        }

        $new = Pasien::create($data);

        $dataBaru = 'ID=' . $new->id . ', Nama=' . ($new->nama_pasien ?? '') . ', NIK=' . ($new->nik ?? $new->no_rm ?? '');
        ActivityLogger::log('pasien', 'INSERT', null, $dataBaru, $new->id);

        return redirect()->route('pasien.index')->with('success', 'Pasien berhasil disalin');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    /**
     * Display a listing of dokters.
     */
    public function index(): View
    {
        $dokters = Dokter::with('poli')->paginate(10);
        return view('admin.dokter.index', ['dokters' => $dokters]);
    }

    /**
     * Show the form for creating a new dokter.
     */
    public function create(): View
    {
        $polis = Poli::all();
        return view('admin.dokter.create', ['polis' => $polis]);
    }

    /**
     * Store a newly created dokter in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_dokter' => 'required|string|max:255',
            'nip' => 'required|string|unique:dokters',
            'spesialisasi' => 'required|string|max:255',
            'poli_id' => 'required|exists:polis,id',
            'no_telepon' => 'nullable|string',
            'alamat' => 'nullable|string',
        ]);

        Dokter::create($validated);

        return redirect()->route('dokter.index')->with('success', 'Dokter berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified dokter.
     */
    public function edit(Dokter $dokter): View
    {
        $polis = Poli::all();
        return view('admin.dokter.edit', ['dokter' => $dokter, 'polis' => $polis]);
    }

    /**
     * Update the specified dokter in storage.
     */
    public function update(Request $request, Dokter $dokter): RedirectResponse
    {
        $validated = $request->validate([
            'nama_dokter' => 'required|string|max:255',
            'nip' => 'required|string|unique:dokters,nip,' . $dokter->id,
            'spesialisasi' => 'required|string|max:255',
            'poli_id' => 'required|exists:polis,id',
            'no_telepon' => 'nullable|string',
            'alamat' => 'nullable|string',
        ]);

        $dokter->update($validated);

        return redirect()->route('dokter.index')->with('success', 'Dokter berhasil diperbarui');
    }

    /**
     * Remove the specified dokter from storage.
     */
    public function destroy(Dokter $dokter): RedirectResponse
    {
        $dokter->delete();
        return redirect()->route('dokter.index')->with('success', 'Dokter berhasil dihapus');
    }
}

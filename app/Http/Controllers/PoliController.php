<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PoliController extends Controller
{
    /**
     * Display a listing of polis.
     */
    public function index(): View
    {
        $polis = Poli::withCount('dokters', 'riwayatMedis')->paginate(10);
        return view('admin.poli.index', ['polis' => $polis]);
    }

    /**
     * Show the form for creating a new poli.
     */
    public function create(): View
    {
        return view('admin.poli.create');
    }

    /**
     * Store a newly created poli in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_poli' => 'required|string|max:255|unique:polis',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'nullable|string|max:255',
        ]);

        Poli::create($validated);

        return redirect()->route('poli.index')->with('success', 'Poli berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified poli.
     */
    public function edit(Poli $poli): View
    {
        return view('admin.poli.edit', ['poli' => $poli]);
    }

    /**
     * Update the specified poli in storage.
     */
    public function update(Request $request, Poli $poli): RedirectResponse
    {
        $validated = $request->validate([
            'nama_poli' => 'required|string|max:255|unique:polis,nama_poli,' . $poli->id,
            'deskripsi' => 'nullable|string',
            'lokasi' => 'nullable|string|max:255',
        ]);

        $poli->update($validated);

        return redirect()->route('poli.index')->with('success', 'Poli berhasil diperbarui');
    }

    /**
     * Remove the specified poli from storage.
     */
    public function destroy(Poli $poli): RedirectResponse
    {
        $poli->delete();
        return redirect()->route('poli.index')->with('success', 'Poli berhasil dihapus');
    }

    /**
     * Duplicate a poli record.
     */
    public function duplicate(Poli $poli): RedirectResponse
    {
        $data = $poli->toArray();
        unset($data['id']);
        if (isset($data['nama_poli'])) {
            $data['nama_poli'] = $data['nama_poli'] . ' (Copy)';
        }

        Poli::create($data);

        return redirect()->route('poli.index')->with('success', 'Poli berhasil disalin');
    }
}

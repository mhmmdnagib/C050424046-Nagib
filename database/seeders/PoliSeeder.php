<?php

namespace Database\Seeders;

use App\Models\Poli;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PoliSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Poli::truncate();
        Schema::enableForeignKeyConstraints();

        // Seed polis to match dokter specializations (IDs kept consistent with DokterSeeder poli_id references)
        $polis = [
            ['nama_poli' => 'Poli Penyakit Dalam', 'deskripsi' => 'Pelayanan penyakit dalam', 'lokasi' => 'Lantai 1'],
            ['nama_poli' => 'Poli Gigi', 'deskripsi' => 'Pelayanan kesehatan gigi dan mulut', 'lokasi' => 'Lantai 2'],
            ['nama_poli' => 'Poli Umum', 'deskripsi' => 'Pelayanan kesehatan umum', 'lokasi' => 'Lantai 1'],
            ['nama_poli' => 'Poli Anak', 'deskripsi' => 'Pelayanan kesehatan anak-anak', 'lokasi' => 'Lantai 2'],
            ['nama_poli' => 'Poli Kandungan', 'deskripsi' => 'Pelayanan kandungan', 'lokasi' => 'Lantai 3'],
        ];

        foreach ($polis as $poli) {
            Poli::create($poli);
        }
    }
}

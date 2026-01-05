<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Dokter::truncate();
        Schema::enableForeignKeyConstraints();

        // Map spesialisasi to the seeded Poli names
        $poliMap = [
            'Penyakit Dalam' => 'Poli Penyakit Dalam',
            'Gigi' => 'Poli Gigi',
            'Umum' => 'Poli Umum',
            'Anak' => 'Poli Anak',
            'Kandungan' => 'Poli Kandungan',
        ];

        $dokters = [
            ['nama_dokter' => 'Dr. Andi Saputra', 'nip' => 'STR123456', 'spesialisasi' => 'Penyakit Dalam'],
            ['nama_dokter' => 'Dr. Nurul Hidayah', 'nip' => 'STR654321', 'spesialisasi' => 'Anak'],
            ['nama_dokter' => 'Dr. Ahmad Fauzi', 'nip' => 'STR123456-1', 'spesialisasi' => 'Umum'],
            ['nama_dokter' => 'Dr. Siti Aminah', 'nip' => 'STR654321-1', 'spesialisasi' => 'Gigi'],
            ['nama_dokter' => 'Dr. Ahmad Fauzi', 'nip' => 'STR123456-2', 'spesialisasi' => 'Umum'],
            ['nama_dokter' => 'Dr. Siti Aminah', 'nip' => 'STR654321-2', 'spesialisasi' => 'Gigi'],
            ['nama_dokter' => 'Dr. Ahmad Fauzi', 'nip' => 'STR123456-3', 'spesialisasi' => 'Umum'],
            ['nama_dokter' => 'Dr. Siti Aminah', 'nip' => 'STR654321-3', 'spesialisasi' => 'Gigi'],
            ['nama_dokter' => 'Dr. Budi Santoso', 'nip' => 'STR789012', 'spesialisasi' => 'Anak'],
            ['nama_dokter' => 'Dr. Rina Marlina', 'nip' => 'STR345678', 'spesialisasi' => 'Kandungan'],
            ['nama_dokter' => 'Dr. Andi Pratama', 'nip' => 'STR901234', 'spesialisasi' => 'Penyakit Dalam'],
            ['nama_dokter' => 'Dr. Ahmad Fauzi', 'nip' => 'STR123456-4', 'spesialisasi' => 'Umum'],
            ['nama_dokter' => 'Dr. Siti Aminah', 'nip' => 'STR654321-4', 'spesialisasi' => 'Gigi'],
            ['nama_dokter' => 'Dr. Budi Santoso', 'nip' => 'STR789012-1', 'spesialisasi' => 'Anak'],
            ['nama_dokter' => 'Dr. Rina Marlina', 'nip' => 'STR345678-1', 'spesialisasi' => 'Kandungan'],
            ['nama_dokter' => 'Dr. Andi Pratama', 'nip' => 'STR901234-1', 'spesialisasi' => 'Penyakit Dalam'],
        ];

        foreach ($dokters as $dokter) {
            $poliName = $poliMap[$dokter['spesialisasi']] ?? null;
            $poliId = null;
            if ($poliName) {
                $poliId = Poli::where('nama_poli', $poliName)->value('id');
            }

            Dokter::create([
                'nama_dokter' => $dokter['nama_dokter'],
                'nip' => $dokter['nip'],
                'spesialisasi' => $dokter['spesialisasi'],
                'poli_id' => $poliId,
            ]);
        }
    }
}

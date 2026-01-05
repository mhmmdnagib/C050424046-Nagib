<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\User;
use App\Models\Poli;
use App\Models\Dokter;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            return;
        }

        // Track queue numbers per poli per date
        $antrianTracker = [];

        $counter = 0;
        foreach ($users as $user) {
            $counter++;
            
            // Create pending schedule - distribute systematically
            $poliId1 = (($counter - 1) % 5) + 1;
            $dokterId1 = (($counter - 1) % 6) + 1;
            $dayOffset1 = $counter; // Each user gets different day
            $tanggal1 = Carbon::tomorrow()->addDays($dayOffset1);
            $tanggalKey1 = $tanggal1->format('Y-m-d') . '_' . $poliId1;
            
            if (!isset($antrianTracker[$tanggalKey1])) {
                $antrianTracker[$tanggalKey1] = 0;
            }
            $antrianTracker[$tanggalKey1]++;
            
            $poli1 = \App\Models\Poli::find($poliId1);
            $poliCode1 = strtoupper(substr($poli1->nama_poli, 0, 2));
            $nomorAntrian1 = sprintf('%s-%s-%03d', $poliCode1, $tanggal1->format('dm'), $antrianTracker[$tanggalKey1]);
            
            Jadwal::create([
                'user_id' => $user->id,
                'poli_id' => $poliId1,
                'dokter_id' => $dokterId1,
                'tanggal_kunjungan' => $tanggal1,
                'jam_kunjungan' => sprintf('%02d:%02d', rand(8, 17), [0, 30][rand(0, 1)]),
                'keluhan' => 'Saya merasa pusing dan mual sudah 3 hari, disertai demam yang tinggi.',
                'status' => 'pending',
                'nomor_antrian' => $nomorAntrian1,
                'urutan_antrian' => $antrianTracker[$tanggalKey1],
            ]);

            // Create confirmed schedule
            $poliId2 = ((($counter - 1) + 2) % 5) + 1;
            $dokterId2 = ((($counter - 1) + 2) % 6) + 1;
            $dayOffset2 = $counter + 20; // Different day range
            $tanggal2 = Carbon::tomorrow()->addDays($dayOffset2);
            $tanggalKey2 = $tanggal2->format('Y-m-d') . '_' . $poliId2;
            
            if (!isset($antrianTracker[$tanggalKey2])) {
                $antrianTracker[$tanggalKey2] = 0;
            }
            $antrianTracker[$tanggalKey2]++;
            
            $poli2 = \App\Models\Poli::find($poliId2);
            $poliCode2 = strtoupper(substr($poli2->nama_poli, 0, 2));
            $nomorAntrian2 = sprintf('%s-%s-%03d', $poliCode2, $tanggal2->format('dm'), $antrianTracker[$tanggalKey2]);
            
            Jadwal::create([
                'user_id' => $user->id,
                'poli_id' => $poliId2,
                'dokter_id' => $dokterId2,
                'tanggal_kunjungan' => $tanggal2,
                'jam_kunjungan' => sprintf('%02d:%02d', rand(8, 17), [0, 30][rand(0, 1)]),
                'keluhan' => 'Kontrol rutin untuk pemeriksaan kesehatan berkala.',
                'status' => 'confirmed',
                'nomor_antrian' => $nomorAntrian2,
                'urutan_antrian' => $antrianTracker[$tanggalKey2],
            ]);

            // Create completed schedule
            $poliId3 = ((($counter - 1) + 4) % 5) + 1;
            $dokterId3 = ((($counter - 1) + 4) % 6) + 1;
            $dayOffset3 = $counter + 2; // Different days in the past
            $tanggal3 = Carbon::now()->subDays($dayOffset3);
            $tanggalKey3 = $tanggal3->format('Y-m-d') . '_' . $poliId3;
            
            if (!isset($antrianTracker[$tanggalKey3])) {
                $antrianTracker[$tanggalKey3] = 0;
            }
            $antrianTracker[$tanggalKey3]++;
            
            $poli3 = \App\Models\Poli::find($poliId3);
            $poliCode3 = strtoupper(substr($poli3->nama_poli, 0, 2));
            $nomorAntrian3 = sprintf('%s-%s-%03d', $poliCode3, $tanggal3->format('dm'), $antrianTracker[$tanggalKey3]);
            
            Jadwal::create([
                'user_id' => $user->id,
                'poli_id' => $poliId3,
                'dokter_id' => $dokterId3,
                'tanggal_kunjungan' => $tanggal3,
                'jam_kunjungan' => sprintf('%02d:%02d', rand(8, 17), [0, 30][rand(0, 1)]),
                'keluhan' => 'Saya ingin melakukan pemeriksaan fisik menyeluruh.',
                'status' => 'completed',
                'nomor_antrian' => $nomorAntrian3,
                'urutan_antrian' => $antrianTracker[$tanggalKey3],
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\RiwayatMedis;
use Illuminate\Database\Seeder;

class RiwayatMedisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $riwayats = [
            ['pasien_id' => 1, 'dokter_id' => 1, 'poli_id' => 1, 'tanggal_kunjungan' => now()->subDays(5), 'keluhan' => 'Demam dan batuk', 'diagnosis' => 'Flu biasa', 'resep' => 'Parasetamol 500mg x3', 'catatan' => 'Istirahat cukup dan minum banyak air'],
            ['pasien_id' => 2, 'dokter_id' => 2, 'poli_id' => 2, 'tanggal_kunjungan' => now()->subDays(4), 'keluhan' => 'Gigi berlubang', 'diagnosis' => 'Karies gigi', 'resep' => 'Obat kumur', 'catatan' => 'Perlu penambalan gigi'],
            ['pasien_id' => 3, 'dokter_id' => 3, 'poli_id' => 3, 'tanggal_kunjungan' => now()->subDays(3), 'keluhan' => 'Penglihatan buram', 'diagnosis' => 'Miopia ringan', 'resep' => 'Kacamata minus 1.5', 'catatan' => 'Kontrol 3 bulan lagi'],
            ['pasien_id' => 4, 'dokter_id' => 4, 'poli_id' => 4, 'tanggal_kunjungan' => now()->subDays(2), 'keluhan' => 'Anak demam tinggi', 'diagnosis' => 'Demam tifoid', 'resep' => 'Antibiotik dan antipiretik', 'catatan' => 'Kontrol darah diperlukan'],
            ['pasien_id' => 5, 'dokter_id' => 5, 'poli_id' => 5, 'tanggal_kunjungan' => now()->subDays(1), 'keluhan' => 'Kehamilan 6 bulan kontrol rutin', 'diagnosis' => 'Kehamilan normal', 'resep' => 'Vitamin prenatal', 'catatan' => 'USG normal, pertumbuhan janin baik'],
            ['pasien_id' => 6, 'dokter_id' => 6, 'poli_id' => 1, 'tanggal_kunjungan' => now(), 'keluhan' => 'Sakit kepala dan pusing', 'diagnosis' => 'Migrain', 'resep' => 'Ibuprofen 400mg x2', 'catatan' => 'Hindari stres dan kurangi begadang'],
            ['pasien_id' => 7, 'dokter_id' => 1, 'poli_id' => 1, 'tanggal_kunjungan' => now()->subHours(2), 'keluhan' => 'Pilek dan bersin', 'diagnosis' => 'Alergi musiman', 'resep' => 'Antihistamin', 'catatan' => 'Hindari debu dan alergen'],
            ['pasien_id' => 8, 'dokter_id' => 2, 'poli_id' => 2, 'tanggal_kunjungan' => now()->subHours(1), 'keluhan' => 'Pembersihan karang gigi', 'diagnosis' => 'Karang gigi', 'resep' => 'Obat kumur khusus', 'catatan' => 'Perawatan profilaksis dilakukan'],
        ];

        foreach ($riwayats as $riwayat) {
            RiwayatMedis::create($riwayat);
        }
    }
}

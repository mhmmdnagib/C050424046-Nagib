<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatMedis extends Model
{
    protected $table = 'riwayat_medis';

    protected $fillable = [
        'pasien_id',
        'dokter_id',
        'poli_id',
        'tanggal_kunjungan',
        'keluhan',
        'diagnosis',
        'resep',
        'catatan',
        'tekanan_darah',
        'suhu_tubuh',
        'berat_badan',
        'tinggi_badan',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'datetime',
        'suhu_tubuh' => 'float',
        'berat_badan' => 'float',
        'tinggi_badan' => 'float',
    ];

    /**
     * Get the pasien that owns the riwayat medis.
     */
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    /**
     * Get the dokter that owns the riwayat medis.
     */
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }

    /**
     * Get the poli that owns the riwayat medis.
     */
    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class, 'poli_id');
    }
}

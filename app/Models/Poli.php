<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poli extends Model
{
    protected $table = 'polis';

    protected $fillable = [
        'nama_poli',
        'deskripsi',
        'lokasi',
    ];

    /**
     * Get the dokters for the poli.
     */
    public function dokters(): HasMany
    {
        return $this->hasMany(Dokter::class, 'poli_id');
    }

    /**
     * Get the riwayat medis records for the poli.
     */
    public function riwayatMedis(): HasMany
    {
        return $this->hasMany(RiwayatMedis::class, 'poli_id');
    }
}

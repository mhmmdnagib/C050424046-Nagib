<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    protected $table = 'dokters';

    protected $fillable = [
        'nama_dokter',
        'nip',
        'spesialisasi',
        'poli_id',
        'no_telepon',
        'alamat',
        'jam_mulai',
        'jam_akhir',
    ];

    public function getJamMulaiAttribute($value)
    {
        if (!$value) return null;
        return substr($value, 0, 5); 
    }

    public function getJamAkhirAttribute($value)
    {
        if (!$value) return null;
        return substr($value, 0, 5); 
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class, 'poli_id');
    }

    public function riwayatMedis(): HasMany
    {
        return $this->hasMany(RiwayatMedis::class, 'dokter_id');
    }
}

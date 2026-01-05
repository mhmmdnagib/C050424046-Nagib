<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pasien extends Model
{
    protected $table = 'pasiens';

    protected $fillable = [
        'user_id',
        'nama_pasien',
        'no_rm',
        'jenis_kelamin',
        'tanggal_lahir',
        'no_telepon',
        'alamat',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Get the user associated with this pasien.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the riwayat medis records for the pasien.
     */
    public function riwayatMedis(): HasMany
    {
        return $this->hasMany(RiwayatMedis::class, 'pasien_id');
    }

    /**
     * Get the jadwals (appointments) for the pasien.
     */
    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'user_id', 'user_id');
    }

    /**
     * Get the umur (age) of the pasien.
     */
    public function getUmurAttribute(): int
    {
        return $this->tanggal_lahir->diffInYears(now());
    }
}

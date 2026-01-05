<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\Poli;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwals';

    protected $fillable = [
        'user_id',
        'poli_id',
        'dokter_id',
        'tanggal_kunjungan',
        'jam_kunjungan',
        'keluhan',
        'status',
        'nomor_antrian',
        'urutan_antrian',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
    ];

    /**
     * Get the user (pasien) that owns the schedule.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the poli associated with the schedule.
     */
    public function poli()
    {
        return $this->belongsTo(Poli::class);
    }

    /**
     * Get the dokter associated with the schedule.
     */
    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }

    /**
     * Get status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'confirmed' => 'success',
            'completed' => 'info',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get status label in Indonesian.
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Belum Selesai',
            'confirmed' => 'Terkonfirmasi',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => 'Tidak Diketahui',
        };
    }

    /**
     * Generate nomor antrian otomatis.
     */
    public static function generateNomorAntrian($tanggalKunjungan, $poliId, $dokterId = null)
    {
        // Format: PO-0102-001 (PO = 2 huruf, DDMM = tanggal, 001 = urutan)
        $poli = Poli::find($poliId);
        if (!$poli) {
            return null;
        }

        $poliCode = strtoupper(substr($poli->nama_poli, 0, 2));
        $tanggal = \Carbon\Carbon::parse($tanggalKunjungan);
        $dateCode = $tanggal->format('dm'); // DDMM format

        // Use a MySQL advisory lock (GET_LOCK) to prevent race conditions when multiple
        // requests generate a queue number concurrently for the same poli+date(+dokter).
        // The lock key is per-poli per-date (and dokter if provided).
        $lockKey = sprintf('jadwal_%s_%s_%s', $poliId, $tanggal->format('Ymd'), $dokterId ?? 'any');

        try {
            // try to obtain lock (wait up to 5 seconds)
            $got = DB::select('SELECT GET_LOCK(?, 5) as got', [$lockKey]);
            if (!empty($got) && isset($got[0]->got) && intval($got[0]->got) === 1) {
                // Count max urutan for this poli (and dokter if provided) on this date (compare date only)
                $query = self::whereDate('tanggal_kunjungan', $tanggal->toDateString())
                    ->where('poli_id', $poliId)
                    ->whereNotNull('urutan_antrian');

                if (!is_null($dokterId)) {
                    $query->where('dokter_id', $dokterId);
                }

                $maxUrutan = $query->max('urutan_antrian');
                $urutan = ($maxUrutan ?? 0) + 1;
                // include poli id to avoid collisions when different polis share same initials
                $nomorAntrian = sprintf('%s-%s-%02d-%03d', $poliCode, $dateCode, $poliId, $urutan);

                // release lock
                DB::select('SELECT RELEASE_LOCK(?)', [$lockKey]);

                return [
                    'nomor' => $nomorAntrian,
                    'urutan' => $urutan,
                ];
            }

            // fallback: no lock obtained, compute without lock (last resort)
            $maxUrutan = self::whereDate('tanggal_kunjungan', $tanggal->toDateString())
                ->where('poli_id', $poliId)
                ->whereNotNull('urutan_antrian')
                ->max('urutan_antrian');

            $urutan = ($maxUrutan ?? 0) + 1;
            $nomorAntrian = sprintf('%s-%s-%02d-%03d', $poliCode, $dateCode, $poliId, $urutan);

            return [
                'nomor' => $nomorAntrian,
                'urutan' => $urutan,
            ];
        } finally {
            // ensure lock release in case it was obtained and not yet released
            try { DB::select('SELECT RELEASE_LOCK(?)', [$lockKey]); } catch (\Throwable $e) { /* ignore */ }
        }
    }
}

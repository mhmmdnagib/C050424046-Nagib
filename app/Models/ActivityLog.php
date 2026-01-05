<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'id_log';
    public $timestamps = false;

    protected $fillable = [
        'nama_tabel',
        'aksi',
        'record_id',
        'data_lama',
        'data_baru',
        'user_akses',
        'waktu',
    ];
}

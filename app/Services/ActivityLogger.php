<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    /**
     * Log an activity. If $deletePrevious is true and $recordId provided,
     * previous logs for the same table+record will be removed.
     */
    public static function log(string $table, string $action, $old = null, $new = null, ?int $recordId = null, ?string $user = null, bool $deletePrevious = true)
    {
        if ($deletePrevious && $recordId) {
            ActivityLog::where('nama_tabel', $table)
                ->where('record_id', $recordId)
                ->delete();
        }

        if (!$user) {
            $user = Auth::check() ? (Auth::user()->name ?? Auth::user()->email ?? 'unknown') : 'system';
        }

        $dataOld = null;
        $dataNew = null;

        if (is_array($old) || is_object($old)) {
            $dataOld = json_encode($old);
        } elseif (!is_null($old)) {
            $dataOld = (string) $old;
        }

        if (is_array($new) || is_object($new)) {
            $dataNew = json_encode($new);
        } elseif (!is_null($new)) {
            $dataNew = (string) $new;
        }

        ActivityLog::create([
            'nama_tabel' => $table,
            'aksi' => $action,
            'record_id' => $recordId,
            'data_lama' => $dataOld,
            'data_baru' => $dataNew,
            'user_akses' => $user,
            'waktu' => now(),
        ]);
    }
}

<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use App\Services\ActivityLogger;

class ActivityObserver
{
    public function created(Model $model): void
    {
        ActivityLogger::log($model->getTable(), 'INSERT', null, $model->toArray(), $model->getKey());
    }

    public function updated(Model $model): void
    {
        ActivityLogger::log($model->getTable(), 'UPDATE', $model->getOriginal(), $model->getAttributes(), $model->getKey());
    }

    public function deleted(Model $model): void
    {
        ActivityLogger::log($model->getTable(), 'DELETE', $model->getOriginal(), null, $model->getKey());
    }
}

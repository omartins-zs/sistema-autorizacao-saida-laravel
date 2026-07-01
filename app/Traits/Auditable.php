<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function ($model) {
            static::logAudit($model, 'create', null, $model->getAttributes());
        });

        static::updated(function ($model) {
            $old = [];
            $new = [];
            foreach ($model->getDirty() as $key => $value) {
                $old[$key] = $model->getOriginal($key);
                $new[$key] = $value;
            }
            // Ignora se apenas timestamps forem atualizados
            if (count(array_diff(array_keys($new), ['updated_at'])) > 0) {
                static::logAudit($model, 'update', $old, $new);
            }
        });

        static::deleted(function ($model) {
            static::logAudit($model, 'delete', $model->getOriginal(), null);
        });
    }

    protected static function logAudit($model, $action, $oldValues, $newValues)
    {
        $userId = Auth::id();
        $primaryKey = $model->getKeyName();

        AuditLog::create([
            'user_id' => $userId,
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->getAttribute($primaryKey),
            'description' => "Model " . class_basename($model) . " {$action}d.",
            'payload' => [
                'old' => $oldValues,
                'new' => $newValues,
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}

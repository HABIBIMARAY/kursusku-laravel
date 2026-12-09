<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(fn ($model) => AuditLog::record('CREATE', $model));

        static::updated(function ($model) {
            $changes = array_keys($model->getChanges());

            if ($changes !== [] && $changes !== ['updated_at']) {
                AuditLog::record('UPDATE', $model);
            }
        });

        static::deleted(fn ($model) => AuditLog::record('DELETE', $model));
    }

    abstract public function auditModule(): string;

    abstract public function auditLabel(): string;
}

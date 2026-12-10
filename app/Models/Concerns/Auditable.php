<?php

namespace App\Models\Concerns;

use App\Models\School;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;

trait Auditable
{
    protected static function bootAuditable(): void
    {
        static::created(function (Model $model) {
            app(AuditLogger::class)->record(
                $model,
                'created',
                null,
                $model->getAttributes(),
                static::resolveSchoolIdForAudit($model),
            );
        });

        static::updated(function (Model $model) {
            $changes = $model->getChanges();

            if (array_keys($changes) === ['updated_at']) {
                return;
            }

            app(AuditLogger::class)->record(
                $model,
                'updated',
                array_intersect_key($model->getOriginal(), $changes),
                $changes,
                static::resolveSchoolIdForAudit($model),
            );
        });

        static::deleted(function (Model $model) {
            app(AuditLogger::class)->record(
                $model,
                'deleted',
                $model->getAttributes(),
                null,
                static::resolveSchoolIdForAudit($model),
            );
        });
    }

    protected static function resolveSchoolIdForAudit(Model $model): ?int
    {
        if ($model instanceof School) {
            return (int) $model->getKey();
        }

        if (array_key_exists('school_id', $model->getAttributes())) {
            $schoolId = $model->getAttribute('school_id');

            return $schoolId !== null ? (int) $schoolId : null;
        }

        try {
            $tenant = Filament::getTenant();
        } catch (\Throwable) {
            $tenant = null;
        }

        return $tenant instanceof School ? (int) $tenant->getKey() : null;
    }
}

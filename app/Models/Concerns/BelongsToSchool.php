<?php

namespace App\Models\Concerns;

use App\Models\School;
use App\Models\Scopes\SchoolScope;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

trait BelongsToSchool
{
    protected static function bootBelongsToSchool(): void
    {
        static::addGlobalScope('school', new SchoolScope);

        static::creating(function (Model $model) {
            if (array_key_exists('school_id', $model->getAttributes())) {
                return;
            }

            $schoolId = static::resolveSchoolIdForCreation();

            if ($schoolId === null) {
                throw new RuntimeException('Sekolah aktif belum ditentukan untuk data '.class_basename($model).'.');
            }

            $model->setAttribute('school_id', $schoolId);
        });
    }

    protected static function resolveSchoolIdForCreation(): ?int
    {
        try {
            $tenant = Filament::getTenant();
        } catch (\Throwable) {
            $tenant = null;
        }

        if ($tenant instanceof School) {
            return (int) $tenant->getKey();
        }

        $user = auth()->user();

        if ($user instanceof User) {
            $schoolIds = $user->schools()->pluck('schools.id')->all();

            if (count($schoolIds) === 1) {
                return (int) $schoolIds[0];
            }
        }

        return null;
    }

    /** @return BelongsTo<School, $this> */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}

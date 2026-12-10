<?php

namespace App\Models\Scopes;

use App\Models\School;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/** @implements Scope<Model> */
class SchoolScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return;
        }

        if ($user->isSuperAdminPlatform()) {
            return;
        }

        $qualifiedColumn = $model->getTable().'.school_id';

        $tenant = $this->currentTenant();

        if ($tenant instanceof School) {
            $builder->where($qualifiedColumn, $tenant->getKey());

            return;
        }

        $schoolIds = $user->schools()->pluck('schools.id')->all();

        if ($schoolIds === []) {
            $builder->whereRaw('1 = 0');

            return;
        }

        $builder->whereIn($qualifiedColumn, $schoolIds);
    }

    protected function currentTenant(): ?School
    {
        try {
            $tenant = Filament::getTenant();
        } catch (\Throwable) {
            return null;
        }

        return $tenant instanceof School ? $tenant : null;
    }
}

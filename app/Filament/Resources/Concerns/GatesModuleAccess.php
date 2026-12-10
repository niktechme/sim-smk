<?php

namespace App\Filament\Resources\Concerns;

use App\Models\School;
use App\Models\User;
use Filament\Facades\Filament;

trait GatesModuleAccess
{
    abstract protected static function moduleCode(): string;

    public static function canAccess(): bool
    {
        $tenant = Filament::getTenant();

        if (! $tenant instanceof School) {
            return true;
        }

        $user = auth()->user();

        if ($user instanceof User && $user->isSuperAdminPlatform()) {
            return true;
        }

        return $tenant->hasModuleEnabled(static::moduleCode());
    }
}

<?php

namespace App\Http\Middleware;

use App\Models\School;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetPermissionsTeamIdFromTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale('id');

        try {
            $tenant = Filament::getTenant();
        } catch (\Throwable) {
            $tenant = null;
        }

        if ($tenant instanceof School) {
            setPermissionsTeamId($tenant->getKey());

            $user = auth()->user();

            if ($user !== null) {
                $user->unsetRelation('roles')->unsetRelation('permissions');
            }
        }

        return $next($request);
    }
}

<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\YayasanSchoolsTable;
use App\Filament\Widgets\YayasanStatsOverview;
use App\Models\School;
use App\Models\User;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class DasborYayasan extends Page
{
    protected string $view = 'filament.pages.dasbor-yayasan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Dasbor Yayasan';

    protected static string|\UnitEnum|null $navigationGroup = 'Dasbor Yayasan';

    protected static ?int $navigationSort = 1;

    /**
     * @param  array<string, mixed>  $parameters
     */
    public static function canAccess(array $parameters = []): bool
    {
        $tenant = Filament::getTenant();

        if (! $tenant instanceof School) {
            return true;
        }

        $user = auth()->user();

        if ($user instanceof User && $user->isSuperAdminPlatform()) {
            return true;
        }

        return $tenant->hasModuleEnabled('M12');
    }

    public function mount(): void
    {
        $tenant = Filament::getTenant();

        if (! $tenant instanceof School) {
            abort(403);
        }

        $user = auth()->user();

        if ($user instanceof User && ! $user->isSuperAdminPlatform() && ! $user->can('View:DasborYayasan')) {
            abort(403);
        }
    }

    /**
     * @return array<class-string>
     */
    protected function getHeaderWidgets(): array
    {
        return [
            YayasanStatsOverview::class,
        ];
    }

    /**
     * @return array<class-string>
     */
    protected function getFooterWidgets(): array
    {
        return [
            YayasanSchoolsTable::class,
        ];
    }

    public function getTitle(): string|Htmlable
    {
        return 'Dasbor Yayasan';
    }
}

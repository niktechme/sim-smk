<?php

namespace App\Filament\Widgets;

use App\Models\School;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class YayasanStatsOverview extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 1;

    protected function getColumns(): int
    {
        return 5;
    }

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user instanceof User && ($user->isSuperAdminPlatform() || $user->can('View:DasborYayasan'));
    }

    protected function getStats(): array
    {
        $tenant = Filament::getTenant();

        if (! $tenant instanceof School) {
            return [];
        }

        $schoolIds = School::query()
            ->where('organization_id', $tenant->organization_id)
            ->pluck('id');

        $totalTagihan = DB::table('student_bills')->whereIn('school_id', $schoolIds)->sum('amount');
        $totalTerbayar = DB::table('student_bills')->whereIn('school_id', $schoolIds)->sum('paid_amount');

        return [
            Stat::make('Jumlah Sekolah', $schoolIds->count())
                ->icon(Heroicon::OutlinedBuildingOffice2),
            Stat::make('Total Siswa', DB::table('students')->whereIn('school_id', $schoolIds)->count())
                ->icon(Heroicon::OutlinedUsers),
            Stat::make('Total GTK', DB::table('teachers')->whereIn('school_id', $schoolIds)->count())
                ->icon(Heroicon::OutlinedIdentification),
            Stat::make('Total Tagihan', 'Rp'.number_format((float) $totalTagihan, 0, ',', '.'))
                ->icon(Heroicon::OutlinedReceiptPercent),
            Stat::make('Sudah Terbayar', 'Rp'.number_format((float) $totalTerbayar, 0, ',', '.'))
                ->icon(Heroicon::OutlinedWallet),
        ];
    }
}

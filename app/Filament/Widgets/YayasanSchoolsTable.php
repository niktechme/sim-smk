<?php

namespace App\Filament\Widgets;

use App\Models\School;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class YayasanSchoolsTable extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 2;

    /**
     * @var int|string|array<string, int|null>
     */
    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user instanceof User && ($user->isSuperAdminPlatform() || $user->can('View:DasborYayasan'));
    }

    public function table(Table $table): Table
    {
        $tenant = Filament::getTenant();
        $organizationId = $tenant instanceof School ? $tenant->organization_id : null;

        return $table
            ->heading('Sekolah dalam Yayasan')
            ->query(fn (): Builder => School::query()
                ->select('schools.*')
                ->where('organization_id', $organizationId)
                ->selectSub(
                    DB::table('students')
                        ->selectRaw('COUNT(*)')
                        ->whereColumn('students.school_id', 'schools.id'),
                    'students_count',
                )
                ->selectSub(
                    DB::table('teachers')
                        ->selectRaw('COUNT(*)')
                        ->whereColumn('teachers.school_id', 'schools.id'),
                    'teachers_count',
                )
                ->selectSub(
                    DB::table('student_attendances')
                        ->selectRaw('COUNT(*)')
                        ->whereColumn('student_attendances.school_id', 'schools.id')
                        ->where('student_attendances.attendance_date', now()->toDateString()),
                    'presensi_hari_ini',
                )
                ->selectSub(
                    DB::table('student_bills')
                        ->selectRaw('COALESCE(SUM(amount), 0)')
                        ->whereColumn('student_bills.school_id', 'schools.id'),
                    'tagihan_total',
                )
                ->selectSub(
                    DB::table('student_bills')
                        ->selectRaw('COALESCE(SUM(paid_amount), 0)')
                        ->whereColumn('student_bills.school_id', 'schools.id'),
                    'terbayar_total',
                ))
            ->columns([
                TextColumn::make('name')->label('Sekolah')->searchable()->sortable(),
                TextColumn::make('npsn')->label('NPSN')->searchable(),
                TextColumn::make('students_count')->label('Siswa')->sortable(),
                TextColumn::make('teachers_count')->label('GTK')->sortable(),
                TextColumn::make('presensi_hari_ini')->label('Presensi Hari Ini')->sortable(),
                TextColumn::make('tagihan_total')->label('Tagihan')->money('IDR')->sortable(),
                TextColumn::make('terbayar_total')->label('Terbayar')->money('IDR')->sortable(),
            ])
            ->paginated(false);
    }
}

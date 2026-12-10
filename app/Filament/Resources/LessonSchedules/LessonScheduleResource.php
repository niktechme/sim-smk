<?php

namespace App\Filament\Resources\LessonSchedules;

use App\Filament\Resources\LessonSchedules\Pages\CreateLessonSchedule;
use App\Filament\Resources\LessonSchedules\Pages\EditLessonSchedule;
use App\Filament\Resources\LessonSchedules\Pages\ListLessonSchedules;
use App\Filament\Resources\LessonSchedules\Schemas\LessonScheduleForm;
use App\Filament\Resources\LessonSchedules\Tables\LessonSchedulesTable;
use App\Models\LessonSchedule;
use App\Models\School;
use App\Models\User;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LessonScheduleResource extends Resource
{
    protected static ?string $model = LessonSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $modelLabel = 'jadwal pelajaran';

    protected static ?string $pluralModelLabel = 'jadwal pelajaran';

    protected static ?string $navigationLabel = 'Jadwal Pelajaran';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Akademik';

    protected static ?int $navigationSort = 11;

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

        return $tenant->hasModuleEnabled('M02');
    }

    public static function form(Schema $schema): Schema
    {
        return LessonScheduleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LessonSchedulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLessonSchedules::route('/'),
            'create' => CreateLessonSchedule::route('/create'),
            'edit' => EditLessonSchedule::route('/{record}/edit'),
        ];
    }
}

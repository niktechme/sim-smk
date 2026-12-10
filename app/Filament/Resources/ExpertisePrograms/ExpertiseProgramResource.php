<?php

namespace App\Filament\Resources\ExpertisePrograms;

use App\Filament\Resources\ExpertisePrograms\Pages\CreateExpertiseProgram;
use App\Filament\Resources\ExpertisePrograms\Pages\EditExpertiseProgram;
use App\Filament\Resources\ExpertisePrograms\Pages\ListExpertisePrograms;
use App\Filament\Resources\ExpertisePrograms\Schemas\ExpertiseProgramForm;
use App\Filament\Resources\ExpertisePrograms\Tables\ExpertiseProgramsTable;
use App\Models\ExpertiseProgram;
use App\Models\School;
use App\Models\User;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ExpertiseProgramResource extends Resource
{
    protected static ?string $model = ExpertiseProgram::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $modelLabel = 'program keahlian';

    protected static ?string $pluralModelLabel = 'program keahlian';

    protected static ?string $navigationLabel = 'Program Keahlian';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Akademik';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'name';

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
        return ExpertiseProgramForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExpertiseProgramsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExpertisePrograms::route('/'),
            'create' => CreateExpertiseProgram::route('/create'),
            'edit' => EditExpertiseProgram::route('/{record}/edit'),
        ];
    }
}

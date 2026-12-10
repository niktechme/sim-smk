<?php

namespace App\Filament\Resources\ExpertiseConcentrations;

use App\Filament\Resources\ExpertiseConcentrations\Pages\CreateExpertiseConcentration;
use App\Filament\Resources\ExpertiseConcentrations\Pages\EditExpertiseConcentration;
use App\Filament\Resources\ExpertiseConcentrations\Pages\ListExpertiseConcentrations;
use App\Filament\Resources\ExpertiseConcentrations\Schemas\ExpertiseConcentrationForm;
use App\Filament\Resources\ExpertiseConcentrations\Tables\ExpertiseConcentrationsTable;
use App\Models\ExpertiseConcentration;
use App\Models\School;
use App\Models\User;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ExpertiseConcentrationResource extends Resource
{
    protected static ?string $model = ExpertiseConcentration::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $modelLabel = 'konsentrasi keahlian';

    protected static ?string $pluralModelLabel = 'konsentrasi keahlian';

    protected static ?string $navigationLabel = 'Konsentrasi Keahlian';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Akademik';

    protected static ?int $navigationSort = 5;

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
        return ExpertiseConcentrationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExpertiseConcentrationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExpertiseConcentrations::route('/'),
            'create' => CreateExpertiseConcentration::route('/create'),
            'edit' => EditExpertiseConcentration::route('/{record}/edit'),
        ];
    }
}

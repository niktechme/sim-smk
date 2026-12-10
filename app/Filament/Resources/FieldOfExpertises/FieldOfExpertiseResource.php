<?php

namespace App\Filament\Resources\FieldOfExpertises;

use App\Filament\Resources\FieldOfExpertises\Pages\CreateFieldOfExpertise;
use App\Filament\Resources\FieldOfExpertises\Pages\EditFieldOfExpertise;
use App\Filament\Resources\FieldOfExpertises\Pages\ListFieldOfExpertises;
use App\Filament\Resources\FieldOfExpertises\Schemas\FieldOfExpertiseForm;
use App\Filament\Resources\FieldOfExpertises\Tables\FieldOfExpertisesTable;
use App\Models\FieldOfExpertise;
use App\Models\School;
use App\Models\User;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FieldOfExpertiseResource extends Resource
{
    protected static ?string $model = FieldOfExpertise::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $modelLabel = 'bidang keahlian';

    protected static ?string $pluralModelLabel = 'bidang keahlian';

    protected static ?string $navigationLabel = 'Bidang Keahlian';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Akademik';

    protected static ?int $navigationSort = 3;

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
        return FieldOfExpertiseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FieldOfExpertisesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFieldOfExpertises::route('/'),
            'create' => CreateFieldOfExpertise::route('/create'),
            'edit' => EditFieldOfExpertise::route('/{record}/edit'),
        ];
    }
}

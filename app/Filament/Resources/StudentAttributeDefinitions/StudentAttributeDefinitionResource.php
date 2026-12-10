<?php

namespace App\Filament\Resources\StudentAttributeDefinitions;

use App\Filament\Resources\StudentAttributeDefinitions\Pages\CreateStudentAttributeDefinition;
use App\Filament\Resources\StudentAttributeDefinitions\Pages\EditStudentAttributeDefinition;
use App\Filament\Resources\StudentAttributeDefinitions\Pages\ListStudentAttributeDefinitions;
use App\Filament\Resources\StudentAttributeDefinitions\Schemas\StudentAttributeDefinitionForm;
use App\Filament\Resources\StudentAttributeDefinitions\Tables\StudentAttributeDefinitionsTable;
use App\Models\School;
use App\Models\StudentAttributeDefinition;
use App\Models\User;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StudentAttributeDefinitionResource extends Resource
{
    protected static ?string $model = StudentAttributeDefinition::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPuzzlePiece;

    protected static ?string $modelLabel = 'atribut tambahan siswa';

    protected static ?string $pluralModelLabel = 'atribut tambahan siswa';

    protected static ?string $navigationLabel = 'Atribut Siswa';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Akademik';

    protected static ?int $navigationSort = 12;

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
        return StudentAttributeDefinitionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentAttributeDefinitionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudentAttributeDefinitions::route('/'),
            'create' => CreateStudentAttributeDefinition::route('/create'),
            'edit' => EditStudentAttributeDefinition::route('/{record}/edit'),
        ];
    }
}

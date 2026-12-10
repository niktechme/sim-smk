<?php

namespace App\Filament\Resources\SchoolModules;

use App\Filament\Resources\SchoolModules\Pages\CreateSchoolModule;
use App\Filament\Resources\SchoolModules\Pages\EditSchoolModule;
use App\Filament\Resources\SchoolModules\Pages\ListSchoolModules;
use App\Filament\Resources\SchoolModules\Schemas\SchoolModuleForm;
use App\Filament\Resources\SchoolModules\Tables\SchoolModulesTable;
use App\Models\SchoolModule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SchoolModuleResource extends Resource
{
    protected static ?string $model = SchoolModule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPuzzlePiece;

    protected static ?string $modelLabel = 'modul sekolah';

    protected static ?string $pluralModelLabel = 'modul sekolah';

    protected static ?string $navigationLabel = 'Modul Sekolah';

    protected static string|\UnitEnum|null $navigationGroup = 'Fondasi Platform';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'module';

    public static function form(Schema $schema): Schema
    {
        return SchoolModuleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SchoolModulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSchoolModules::route('/'),
            'create' => CreateSchoolModule::route('/create'),
            'edit' => EditSchoolModule::route('/{record}/edit'),
        ];
    }
}

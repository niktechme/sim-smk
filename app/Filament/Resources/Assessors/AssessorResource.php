<?php

namespace App\Filament\Resources\Assessors;

use App\Filament\Resources\Assessors\Pages\CreateAssessor;
use App\Filament\Resources\Assessors\Pages\EditAssessor;
use App\Filament\Resources\Assessors\Pages\ListAssessors;
use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Models\Assessor;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AssessorResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = Assessor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?string $modelLabel = 'asesor';

    protected static ?string $pluralModelLabel = 'asesor';

    protected static ?string $navigationLabel = 'Asesor';

    protected static string|\UnitEnum|null $navigationGroup = 'Uji Kompetensi';

    protected static ?int $navigationSort = 2;

    protected static function moduleCode(): string
    {
        return 'M07';
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->label('Nama Asesor')->required()->maxLength(255)->columnSpanFull(),
                Select::make('type')->label('Jenis Asesor')->options([
                    'internal' => 'Internal',
                    'eksternal' => 'Eksternal',
                ])->required()->default('internal'),
                TextInput::make('organization')->label('Organisasi / LSP')->nullable()->maxLength(255),
                TextInput::make('expertise')->label('Bidang Keahlian')->nullable()->maxLength(255),
                TextInput::make('phone')->label('Nomor Telepon')->tel()->nullable()->maxLength(255),
                TextInput::make('email')->label('Surel')->email()->nullable()->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Asesor')->searchable()->sortable(),
                TextColumn::make('type_label')->label('Jenis'),
                TextColumn::make('organization')->label('Organisasi')->placeholder('—')->toggleable(),
                TextColumn::make('expertise')->label('Keahlian')->placeholder('—')->toggleable(),
                TextColumn::make('phone')->label('Telepon')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')->label('Jenis Asesor')->options([
                    'internal' => 'Internal',
                    'eksternal' => 'Eksternal',
                ]),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()->label('Hapus Terpilih')]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssessors::route('/'),
            'create' => CreateAssessor::route('/create'),
            'edit' => EditAssessor::route('/{record}/edit'),
        ];
    }
}

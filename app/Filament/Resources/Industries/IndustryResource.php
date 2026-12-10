<?php

namespace App\Filament\Resources\Industries;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\Industries\Pages\CreateIndustry;
use App\Filament\Resources\Industries\Pages\EditIndustry;
use App\Filament\Resources\Industries\Pages\ListIndustries;
use App\Models\Industry;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class IndustryResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = Industry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $modelLabel = 'DUDIKA';

    protected static ?string $pluralModelLabel = 'DUDIKA';

    protected static ?string $navigationLabel = 'DUDIKA';

    protected static string|\UnitEnum|null $navigationGroup = 'PKL';

    protected static ?int $navigationSort = 1;

    protected static function moduleCode(): string
    {
        return 'M03';
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->label('Nama Industri')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('business_field')->label('Bidang Usaha')->nullable()->maxLength(255),
                TextInput::make('contact_person')->label('Narasumber / Kontak')->nullable()->maxLength(255),
                TextInput::make('phone')->label('Nomor Telepon')->tel()->nullable()->maxLength(255),
                TextInput::make('email')->label('Surel')->email()->nullable()->maxLength(255),
                TextInput::make('website')->label('Situs Web')->url()->nullable()->maxLength(255),
                TextInput::make('quota')->label('Kuota Penerimaan')->numeric()->minValue(0)->nullable(),
                Toggle::make('is_active')->label('Aktif')->default(true),
                Textarea::make('address')->label('Alamat')->rows(3)->nullable()->columnSpanFull(),
                Textarea::make('description')->label('Keterangan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Industri')->searchable()->sortable(),
                TextColumn::make('business_field')->label('Bidang Usaha')->searchable()->toggleable(),
                TextColumn::make('contact_person')->label('Narasumber')->toggleable(),
                TextColumn::make('phone')->label('Telepon')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('quota')->label('Kuota'),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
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
            'index' => ListIndustries::route('/'),
            'create' => CreateIndustry::route('/create'),
            'edit' => EditIndustry::route('/{record}/edit'),
        ];
    }
}

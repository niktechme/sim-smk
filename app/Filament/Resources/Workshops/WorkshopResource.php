<?php

namespace App\Filament\Resources\Workshops;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\Workshops\Pages\CreateWorkshop;
use App\Filament\Resources\Workshops\Pages\EditWorkshop;
use App\Filament\Resources\Workshops\Pages\ListWorkshops;
use App\Models\Workshop;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class WorkshopResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = Workshop::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $modelLabel = 'bengkel/laboratorium';

    protected static ?string $pluralModelLabel = 'bengkel/laboratorium';

    protected static ?string $navigationLabel = 'Bengkel & Laboratorium';

    protected static string|\UnitEnum|null $navigationGroup = 'Bengkel & Lab';

    protected static ?int $navigationSort = 1;

    protected static function moduleCode(): string
    {
        return 'M08';
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->label('Nama Bengkel / Laboratorium')->required()->maxLength(255)
                    ->unique(
                        table: 'workshops',
                        column: 'name',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('school_id', Filament::getTenant()?->getKey()),
                    )->columnSpanFull(),
                Select::make('type')->label('Jenis')->options([
                    'bengkel' => 'Bengkel',
                    'laboratorium' => 'Laboratorium',
                ])->required()->default('bengkel'),
                TextInput::make('location')->label('Lokasi')->nullable()->maxLength(255),
                Select::make('manager_teacher_id')->label('Kepala Bengkel / Penanggung Jawab')->relationship('managerTeacher', 'name')->searchable()->preload()->nullable()->columnSpanFull(),
                Textarea::make('description')->label('Keterangan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('type_label')->label('Jenis'),
                TextColumn::make('location')->label('Lokasi')->placeholder('—')->toggleable(),
                TextColumn::make('managerTeacher.name')->label('Penanggung Jawab')->placeholder('—')->toggleable(),
                TextColumn::make('tools_count')->label('Jumlah Alat')->counts('tools'),
                TextColumn::make('consumable_materials_count')->label('Jumlah Bahan')->counts('consumableMaterials'),
            ])
            ->filters([
                SelectFilter::make('type')->label('Jenis')->options([
                    'bengkel' => 'Bengkel',
                    'laboratorium' => 'Laboratorium',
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
            'index' => ListWorkshops::route('/'),
            'create' => CreateWorkshop::route('/create'),
            'edit' => EditWorkshop::route('/{record}/edit'),
        ];
    }
}

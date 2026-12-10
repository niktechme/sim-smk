<?php

namespace App\Filament\Resources\ConsumableMaterials;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\ConsumableMaterials\Pages\CreateConsumableMaterial;
use App\Filament\Resources\ConsumableMaterials\Pages\EditConsumableMaterial;
use App\Filament\Resources\ConsumableMaterials\Pages\ListConsumableMaterials;
use App\Models\ConsumableMaterial;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class ConsumableMaterialResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = ConsumableMaterial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPuzzlePiece;

    protected static ?string $modelLabel = 'bahan habis pakai';

    protected static ?string $pluralModelLabel = 'bahan habis pakai';

    protected static ?string $navigationLabel = 'Bahan Habis Pakai';

    protected static string|\UnitEnum|null $navigationGroup = 'Bengkel & Lab';

    protected static ?int $navigationSort = 4;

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
                Select::make('workshop_id')->label('Bengkel / Laboratorium')->relationship('workshop', 'name')->searchable()->preload()->required(),
                TextInput::make('code')->label('Kode Bahan')->required()->maxLength(100)
                    ->unique(
                        table: 'consumable_materials',
                        column: 'code',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('school_id', Filament::getTenant()?->getKey()),
                    ),
                TextInput::make('name')->label('Nama Bahan')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('unit')->label('Satuan')->nullable()->maxLength(50)->helperText('Contoh: pcs, liter, meter, kg.'),
                TextInput::make('stock')->label('Stok Saat Ini')->numeric()->minValue(0)->step(0.01)->required()->default(0),
                TextInput::make('minimum_stock')->label('Stok Minimum')->numeric()->minValue(0)->step(0.01)->nullable()
                    ->helperText('Batas bawah untuk peringatan stok rendah.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Bahan')->searchable()->sortable(),
                TextColumn::make('code')->label('Kode')->searchable(),
                TextColumn::make('workshop.name')->label('Bengkel / Lab'),
                TextColumn::make('unit')->label('Satuan')->placeholder('—'),
                TextColumn::make('stock')->label('Stok'),
                TextColumn::make('is_low_stock')->label('Stok Rendah')->formatStateUsing(fn (bool $state): string => $state ? 'Ya' : 'Tidak')->badge()->color(fn (bool $state): string => $state ? 'danger' : 'gray'),
            ])
            ->filters([
                SelectFilter::make('workshop_id')->label('Bengkel / Lab')->relationship('workshop', 'name')->searchable()->preload(),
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
            'index' => ListConsumableMaterials::route('/'),
            'create' => CreateConsumableMaterial::route('/create'),
            'edit' => EditConsumableMaterial::route('/{record}/edit'),
        ];
    }
}

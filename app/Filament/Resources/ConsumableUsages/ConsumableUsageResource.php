<?php

namespace App\Filament\Resources\ConsumableUsages;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\ConsumableUsages\Pages\CreateConsumableUsage;
use App\Filament\Resources\ConsumableUsages\Pages\EditConsumableUsage;
use App\Filament\Resources\ConsumableUsages\Pages\ListConsumableUsages;
use App\Models\ConsumableMaterial;
use App\Models\ConsumableUsage;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ConsumableUsageResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = ConsumableUsage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $modelLabel = 'pemakaian bahan';

    protected static ?string $pluralModelLabel = 'pemakaian bahan';

    protected static ?string $navigationLabel = 'Pemakaian Bahan';

    protected static string|\UnitEnum|null $navigationGroup = 'Bengkel & Lab';

    protected static ?int $navigationSort = 5;

    protected static function moduleCode(): string
    {
        return 'M08';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('consumable_material_id')->label('Bahan Habis Pakai')->relationship('material', 'name')->searchable()->preload()->required()->columnSpanFull(),
                Select::make('class_group_id')->label('Rombel Pemakai')->relationship('classGroup', 'name')->searchable()->preload()->nullable(),
                TextInput::make('quantity_used')->label('Jumlah Dipakai')->numeric()->minValue(0)->step(0.01)->required()
                    ->rules(function (Get $get, ?ConsumableUsage $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $materialId = $get('consumable_material_id');

                                if (blank($value) || blank($materialId)) {
                                    return;
                                }

                                $material = ConsumableMaterial::query()->whereKey($materialId)->first();

                                if (! $material) {
                                    return;
                                }

                                $alreadyUsed = ($record?->exists && (int) $record->consumable_material_id === (int) $materialId)
                                    ? (float) $record->quantity_used
                                    : 0.0;

                                $available = (float) $material->stock + $alreadyUsed;

                                if ((float) $value > $available) {
                                    $availableLabel = rtrim(rtrim(number_format($available, 2, '.', ''), '0'), '.');
                                    $fail("Jumlah pemakaian melebihi stok yang tersedia (tersisa {$availableLabel}).");
                                }
                            },
                        ];
                    }),
                DatePicker::make('used_at')->label('Tanggal Pakai')->native(false),
                TextInput::make('used_by_name')->label('Dipakai Oleh')->nullable()->maxLength(255),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('used_at')->label('Tanggal')->date('d/m/Y')->sortable(),
                TextColumn::make('material.name')->label('Bahan')->searchable()->sortable(),
                TextColumn::make('classGroup.name')->label('Rombel')->placeholder('—')->toggleable(),
                TextColumn::make('quantity_used')->label('Jumlah Dipakai'),
                TextColumn::make('used_by_name')->label('Dipakai Oleh')->placeholder('—')->toggleable(),
            ])
            ->defaultSort('used_at', 'desc')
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
            'index' => ListConsumableUsages::route('/'),
            'create' => CreateConsumableUsage::route('/create'),
            'edit' => EditConsumableUsage::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\WorkshopTools;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\WorkshopTools\Pages\CreateWorkshopTool;
use App\Filament\Resources\WorkshopTools\Pages\EditWorkshopTool;
use App\Filament\Resources\WorkshopTools\Pages\ListWorkshopTools;
use App\Models\WorkshopTool;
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

class WorkshopToolResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = WorkshopTool::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static ?string $modelLabel = 'alat bengkel';

    protected static ?string $pluralModelLabel = 'alat bengkel';

    protected static ?string $navigationLabel = 'Inventaris Alat';

    protected static string|\UnitEnum|null $navigationGroup = 'Bengkel & Lab';

    protected static ?int $navigationSort = 2;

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
                TextInput::make('code')->label('Kode Alat')->required()->maxLength(100)
                    ->unique(
                        table: 'workshop_tools',
                        column: 'code',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('school_id', Filament::getTenant()?->getKey()),
                    ),
                TextInput::make('name')->label('Nama Alat')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('brand')->label('Merek')->nullable()->maxLength(255),
                Select::make('condition')->label('Kondisi')->options([
                    'baik' => 'Baik',
                    'rusak_ringan' => 'Rusak Ringan',
                    'rusak_berat' => 'Rusak Berat',
                ])->required()->default('baik'),
                TextInput::make('quantity')->label('Jumlah')->numeric()->minValue(0)->required()->default(1),
                TextInput::make('purchase_year')->label('Tahun Pengadaan')->numeric()->minValue(1980)->maxValue(2100)->nullable(),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Alat')->searchable()->sortable(),
                TextColumn::make('code')->label('Kode')->searchable(),
                TextColumn::make('workshop.name')->label('Bengkel / Lab'),
                TextColumn::make('brand')->label('Merek')->placeholder('—')->toggleable(),
                TextColumn::make('condition')->label('Kondisi')->badge()->color(fn (string $state): string => match ($state) {
                    'baik' => 'success',
                    'rusak_ringan' => 'warning',
                    default => 'danger',
                }),
                TextColumn::make('quantity')->label('Jumlah'),
            ])
            ->filters([
                SelectFilter::make('workshop_id')->label('Bengkel / Lab')->relationship('workshop', 'name')->searchable()->preload(),
                SelectFilter::make('condition')->label('Kondisi')->options([
                    'baik' => 'Baik',
                    'rusak_ringan' => 'Rusak Ringan',
                    'rusak_berat' => 'Rusak Berat',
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
            'index' => ListWorkshopTools::route('/'),
            'create' => CreateWorkshopTool::route('/create'),
            'edit' => EditWorkshopTool::route('/{record}/edit'),
        ];
    }
}

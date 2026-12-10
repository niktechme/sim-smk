<?php

namespace App\Filament\Resources\CocurricularDimensions;

use App\Filament\Resources\CocurricularDimensions\Pages\CreateCocurricularDimension;
use App\Filament\Resources\CocurricularDimensions\Pages\EditCocurricularDimension;
use App\Filament\Resources\CocurricularDimensions\Pages\ListCocurricularDimensions;
use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Models\CocurricularDimension;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class CocurricularDimensionResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = CocurricularDimension::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static ?string $modelLabel = 'dimensi kokurikuler';

    protected static ?string $pluralModelLabel = 'dimensi kokurikuler';

    protected static ?string $navigationLabel = 'Dimensi Kokurikuler';

    protected static string|\UnitEnum|null $navigationGroup = 'Penilaian';

    protected static ?int $navigationSort = 2;

    protected static function moduleCode(): string
    {
        return 'M05';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('code')->label('Kode Dimensi')->required()->maxLength(100)
                    ->unique(
                        table: 'cocurricular_dimensions',
                        column: 'code',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('school_id', Filament::getTenant()?->getKey()),
                    ),
                TextInput::make('name')->label('Nama Dimensi')->required()->maxLength(255),
                TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                TagsInput::make('rubric_levels')->label('Jenjang Rubrik')->placeholder('Tambahkan jenjang, misalnya Sangat Baik')
                    ->helperText('Daftar predikat rubrik untuk dimensi ini, contoh: Sangat Baik, Baik, Cukup.')
                    ->columnSpanFull(),
                Textarea::make('description')->label('Keterangan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Dimensi')->searchable()->sortable(),
                TextColumn::make('code')->label('Kode')->searchable(),
                TextColumn::make('rubric_levels')
                    ->label('Jenjang Rubrik')
                    ->formatStateUsing(fn (mixed $state): string => is_array($state) ? implode(', ', $state) : '-'),
                TextColumn::make('sort_order')->label('Urutan')->sortable(),
                TextColumn::make('assessments_count')->label('Jumlah Penilaian')->counts('assessments'),
            ])
            ->defaultSort('sort_order')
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
            'index' => ListCocurricularDimensions::route('/'),
            'create' => CreateCocurricularDimension::route('/create'),
            'edit' => EditCocurricularDimension::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\FeeTypes;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\FeeTypes\Pages\CreateFeeType;
use App\Filament\Resources\FeeTypes\Pages\EditFeeType;
use App\Filament\Resources\FeeTypes\Pages\ListFeeTypes;
use App\Models\FeeType;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class FeeTypeResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = FeeType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $modelLabel = 'jenis biaya';

    protected static ?string $pluralModelLabel = 'jenis biaya';

    protected static ?string $navigationLabel = 'Jenis Biaya';

    protected static string|\UnitEnum|null $navigationGroup = 'Keuangan Siswa';

    protected static ?int $navigationSort = 1;

    protected static function moduleCode(): string
    {
        return 'M10';
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('academic_year_id')->label('Tahun Ajaran')->relationship('academicYear', 'name')->searchable()->preload()->required()->live(),
                TextInput::make('code')->label('Kode Biaya')->required()->maxLength(100)
                    ->unique(
                        table: 'fee_types',
                        column: 'code',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule->where('school_id', Filament::getTenant()?->getKey())->where('academic_year_id', $get('academic_year_id')),
                    ),
                TextInput::make('name')->label('Nama Biaya')->required()->maxLength(255)->columnSpanFull(),
                Select::make('grade_level')->label('Tingkat (opsional)')->options([
                    'X' => 'X',
                    'XI' => 'XI',
                    'XII' => 'XII',
                ])->nullable()->helperText('Kosongkan bila tarif berlaku untuk semua tingkat.'),
                TextInput::make('amount')->label('Tarif')->numeric()->minValue(0)->step(0.01)->required()->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Biaya')->searchable()->sortable(),
                TextColumn::make('code')->label('Kode')->searchable(),
                TextColumn::make('academicYear.name')->label('Tahun Ajaran'),
                TextColumn::make('grade_level')->label('Tingkat')->placeholder('Semua'),
                TextColumn::make('amount')->label('Tarif')->money('IDR'),
                TextColumn::make('bills_count')->label('Jumlah Tagihan')->counts('bills'),
            ])
            ->filters([
                SelectFilter::make('academic_year_id')->label('Tahun Ajaran')->relationship('academicYear', 'name'),
                SelectFilter::make('grade_level')->label('Tingkat')->options([
                    'X' => 'X',
                    'XI' => 'XI',
                    'XII' => 'XII',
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
            'index' => ListFeeTypes::route('/'),
            'create' => CreateFeeType::route('/create'),
            'edit' => EditFeeType::route('/{record}/edit'),
        ];
    }
}

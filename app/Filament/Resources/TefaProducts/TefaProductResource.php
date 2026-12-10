<?php

namespace App\Filament\Resources\TefaProducts;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\TefaProducts\Pages\CreateTefaProduct;
use App\Filament\Resources\TefaProducts\Pages\EditTefaProduct;
use App\Filament\Resources\TefaProducts\Pages\ListTefaProducts;
use App\Models\TefaProduct;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class TefaProductResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = TefaProduct::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingCart;

    protected static ?string $modelLabel = 'produk/jasa TEFA';

    protected static ?string $pluralModelLabel = 'produk/jasa TEFA';

    protected static ?string $navigationLabel = 'Produk & Jasa TEFA';

    protected static string|\UnitEnum|null $navigationGroup = 'Teaching Factory';

    protected static ?int $navigationSort = 1;

    protected static function moduleCode(): string
    {
        return 'M09';
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('code')->label('Kode Produk/Jasa')->required()->maxLength(100)
                    ->unique(
                        table: 'tefa_products',
                        column: 'code',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('school_id', Filament::getTenant()?->getKey()),
                    ),
                TextInput::make('name')->label('Nama Produk/Jasa')->required()->maxLength(255),
                Select::make('type')->label('Jenis')->options([
                    'produk' => 'Produk',
                    'jasa' => 'Jasa',
                ])->required()->default('produk'),
                Select::make('expertise_concentration_id')->label('Konsentrasi Keahlian')->relationship('expertiseConcentration', 'name')->searchable()->preload()->nullable(),
                TextInput::make('price')->label('Harga')->numeric()->minValue(0)->step(0.01)->required()->default(0),
                TextInput::make('unit')->label('Satuan')->nullable()->maxLength(50)->helperText('Contoh: unit, paket, jam.'),
                FileUpload::make('photo_path')->label('Foto Produk')->disk('public')->directory('tefa')->image()->visibility('public')->nullable()->columnSpanFull(),
                Toggle::make('is_active')->label('Aktif')->default(true),
                Textarea::make('description')->label('Keterangan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_path')->label('Foto')->disk('public')->circular(),
                TextColumn::make('name')->label('Nama Produk/Jasa')->searchable()->sortable(),
                TextColumn::make('code')->label('Kode')->searchable(),
                TextColumn::make('type')->label('Jenis')->badge()->formatStateUsing(fn (string $state): string => $state === 'jasa' ? 'Jasa' : 'Produk'),
                TextColumn::make('expertiseConcentration.name')->label('Konsentrasi')->placeholder('—')->toggleable(),
                TextColumn::make('price')->label('Harga')->money('IDR'),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([
                SelectFilter::make('type')->label('Jenis')->options([
                    'produk' => 'Produk',
                    'jasa' => 'Jasa',
                ]),
                TernaryFilter::make('is_active')->label('Status Aktif'),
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
            'index' => ListTefaProducts::route('/'),
            'create' => CreateTefaProduct::route('/create'),
            'edit' => EditTefaProduct::route('/{record}/edit'),
        ];
    }
}

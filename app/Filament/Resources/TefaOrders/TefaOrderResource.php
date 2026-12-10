<?php

namespace App\Filament\Resources\TefaOrders;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\TefaOrders\Pages\CreateTefaOrder;
use App\Filament\Resources\TefaOrders\Pages\EditTefaOrder;
use App\Filament\Resources\TefaOrders\Pages\ListTefaOrders;
use App\Models\TefaOrder;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rules\Unique;

class TefaOrderResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = TefaOrder::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingCart;

    protected static ?string $modelLabel = 'pesanan TEFA';

    protected static ?string $pluralModelLabel = 'pesanan TEFA';

    protected static ?string $navigationLabel = 'Pesanan TEFA';

    protected static string|\UnitEnum|null $navigationGroup = 'Teaching Factory';

    protected static ?int $navigationSort = 2;

    protected static function moduleCode(): string
    {
        return 'M09';
    }

    protected static ?string $recordTitleAttribute = 'code';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('code')->label('Kode Pesanan')->required()->maxLength(100)
                    ->unique(
                        table: 'tefa_orders',
                        column: 'code',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('school_id', Filament::getTenant()?->getKey()),
                    ),
                TextInput::make('customer_name')->label('Nama Pelanggan')->required()->maxLength(255),
                TextInput::make('customer_phone')->label('Telepon Pelanggan')->tel()->nullable()->maxLength(255),
                Select::make('customer_type')->label('Jenis Pelanggan')->options([
                    'internal' => 'Internal',
                    'eksternal' => 'Eksternal',
                ])->required()->default('eksternal'),
                DatePicker::make('order_date')->label('Tanggal Pesanan')->native(false),
                DatePicker::make('due_date')->label('Batas Selesai')->native(false)
                    ->rules(function (Get $get): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                $orderDate = $get('order_date');

                                if (blank($value) || blank($orderDate)) {
                                    return;
                                }

                                if (Carbon::parse($value)->lt(Carbon::parse($orderDate))) {
                                    $fail('Batas selesai harus sama dengan atau setelah tanggal pesanan.');
                                }
                            },
                        ];
                    }),
                Select::make('status')->label('Status')->options([
                    'baru' => 'Baru',
                    'produksi' => 'Produksi',
                    'selesai' => 'Selesai',
                    'diserahkan' => 'Diserahkan',
                    'dibatalkan' => 'Dibatalkan',
                ])->required()->default('baru'),
                Repeater::make('items')
                    ->relationship()
                    ->defaultItems(0)
                    ->label('Rincian Produk/Jasa')
                    ->schema([
                        Select::make('tefa_product_id')->label('Produk/Jasa')->relationship('product', 'name')->searchable()->preload()->required(),
                        TextInput::make('quantity')->label('Jumlah')->numeric()->minValue(1)->required()->default(1),
                        TextInput::make('unit_price')->label('Harga Satuan')->numeric()->minValue(0)->step(0.01)
                            ->helperText('Kosongkan untuk memakai harga katalog produk.'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Kode Pesanan')->searchable()->sortable(),
                TextColumn::make('customer_name')->label('Pelanggan')->searchable()->sortable(),
                TextColumn::make('customer_type')->label('Jenis Pelanggan')->badge()->formatStateUsing(fn (string $state): string => $state === 'internal' ? 'Internal' : 'Eksternal'),
                TextColumn::make('status_label')->label('Status')->badge(),
                TextColumn::make('total_amount')->label('Total')->money('IDR'),
                TextColumn::make('due_date')->label('Batas Selesai')->date('d/m/Y')->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options([
                    'baru' => 'Baru',
                    'produksi' => 'Produksi',
                    'selesai' => 'Selesai',
                    'diserahkan' => 'Diserahkan',
                    'dibatalkan' => 'Dibatalkan',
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
            'index' => ListTefaOrders::route('/'),
            'create' => CreateTefaOrder::route('/create'),
            'edit' => EditTefaOrder::route('/{record}/edit'),
        ];
    }
}

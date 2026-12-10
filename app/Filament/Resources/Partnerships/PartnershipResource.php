<?php

namespace App\Filament\Resources\Partnerships;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\Partnerships\Pages\CreatePartnership;
use App\Filament\Resources\Partnerships\Pages\EditPartnership;
use App\Filament\Resources\Partnerships\Pages\ListPartnerships;
use App\Models\Partnership;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class PartnershipResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = Partnership::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $modelLabel = 'kerja sama';

    protected static ?string $pluralModelLabel = 'kerja sama';

    protected static ?string $navigationLabel = 'Kerja Sama / MoU';

    protected static string|\UnitEnum|null $navigationGroup = 'PKL';

    protected static ?int $navigationSort = 2;

    protected static function moduleCode(): string
    {
        return 'M03';
    }

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('industry_id')->label('Industri')->relationship('industry', 'name')->searchable()->preload()->required()->columnSpanFull(),
                TextInput::make('title')->label('Judul Kerja Sama')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('agreement_number')->label('Nomor Dokumen')->nullable()->maxLength(255),
                DatePicker::make('starts_on')->label('Mulai Berlaku')->native(false),
                DatePicker::make('ends_on')->label('Berakhir Pada')->native(false)
                    ->rules(function (Get $get): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                $startsOn = $get('starts_on');

                                if (blank($value) || blank($startsOn)) {
                                    return;
                                }

                                if (Carbon::parse($value)->lt(Carbon::parse($startsOn))) {
                                    $fail('Tanggal berakhir harus sama dengan atau setelah tanggal mulai berlaku.');
                                }
                            },
                        ];
                    }),
                Toggle::make('is_active')->label('Aktif')->default(true),
                FileUpload::make('document_path')->label('Dokumen MoU')->disk('local')->directory('kemitraan')->acceptedFileTypes(['application/pdf'])->nullable()->columnSpanFull(),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul Kerja Sama')->searchable()->sortable(),
                TextColumn::make('industry.name')->label('Industri')->sortable(),
                TextColumn::make('agreement_number')->label('Nomor Dokumen')->toggleable(),
                TextColumn::make('ends_on')->label('Berakhir')->date('d/m/Y'),
                IconColumn::make('is_expiring_soon')->label('Segera Berakhir')->boolean(),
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
            'index' => ListPartnerships::route('/'),
            'create' => CreatePartnership::route('/create'),
            'edit' => EditPartnership::route('/{record}/edit'),
        ];
    }
}

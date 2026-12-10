<?php

namespace App\Filament\Resources\StudentPayments;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\StudentPayments\Pages\CreateStudentPayment;
use App\Filament\Resources\StudentPayments\Pages\EditStudentPayment;
use App\Filament\Resources\StudentPayments\Pages\ListStudentPayments;
use App\Models\StudentPayment;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StudentPaymentResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = StudentPayment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWallet;

    protected static ?string $modelLabel = 'pembayaran siswa';

    protected static ?string $pluralModelLabel = 'pembayaran siswa';

    protected static ?string $navigationLabel = 'Pembayaran Siswa';

    protected static string|\UnitEnum|null $navigationGroup = 'Keuangan Siswa';

    protected static ?int $navigationSort = 3;

    protected static function moduleCode(): string
    {
        return 'M10';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('student_bill_id')->label('Tagihan Siswa')->relationship('bill', 'description')->searchable()->preload()->required()->columnSpanFull(),
                TextInput::make('amount')->label('Jumlah Bayar')->numeric()->minValue(0)->step(0.01)->required(),
                DateTimePicker::make('paid_at')->label('Tanggal Pembayaran')->default(now()),
                Select::make('method')->label('Metode Pembayaran')->options([
                    'tunai' => 'Tunai',
                    'transfer' => 'Transfer Bank',
                    'kartu' => 'Kartu',
                    'lainnya' => 'Lainnya',
                ])->nullable(),
                TextInput::make('reference')->label('Referensi / Bukti Transfer')->nullable()->maxLength(255),
                Select::make('recorded_by_user_id')->label('Dicatat Oleh')->relationship('recordedBy', 'email')->searchable()->preload()->default(fn () => auth()->id())->nullable(),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('paid_at')->label('Tanggal Bayar')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('bill.student.name')->label('Siswa')->searchable()->sortable(),
                TextColumn::make('bill.description')->label('Tagihan')->searchable()->toggleable(),
                TextColumn::make('amount')->label('Jumlah Bayar')->money('IDR')->sortable(),
                TextColumn::make('method')->label('Metode')->placeholder('—')->toggleable(),
                TextColumn::make('reference')->label('Referensi')->placeholder('—')->toggleable(),
            ])
            ->defaultSort('paid_at', 'desc')
            ->recordActions([
                Action::make('cetakKuitansi')
                    ->label('Cetak Kuitansi')
                    ->icon(Heroicon::OutlinedReceiptPercent)
                    ->url(fn (StudentPayment $record): string => route('keuangan.kuitansi', $record->getKey()))
                    ->openUrlInNewTab(),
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
            'index' => ListStudentPayments::route('/'),
            'create' => CreateStudentPayment::route('/create'),
            'edit' => EditStudentPayment::route('/{record}/edit'),
        ];
    }
}

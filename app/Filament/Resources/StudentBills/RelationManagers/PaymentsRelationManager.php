<?php

namespace App\Filament\Resources\StudentBills\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $title = 'Riwayat Pembayaran';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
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

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('amount')
            ->columns([
                TextColumn::make('paid_at')->label('Tanggal Bayar')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('amount')->label('Jumlah Bayar')->money('IDR')->sortable(),
                TextColumn::make('method')->label('Metode')->placeholder('—'),
                TextColumn::make('reference')->label('Referensi')->placeholder('—')->toggleable(),
                TextColumn::make('recordedBy.email')->label('Dicatat Oleh')->placeholder('—')->toggleable(),
            ])
            ->defaultSort('paid_at', 'desc')
            ->headerActions([
                CreateAction::make()->label('Tambah Pembayaran'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()->label('Hapus Terpilih')]),
            ]);
    }
}

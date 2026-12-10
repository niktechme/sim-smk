<?php

namespace App\Filament\Resources\StudentAttributeDefinitions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StudentAttributeDefinitionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Atribut')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('code')
                    ->label('Kode')
                    ->searchable(),
                TextColumn::make('type')
                    ->label('Tipe Nilai')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'number' => 'Angka',
                        'date' => 'Tanggal',
                        'boolean' => 'Ya / Tidak',
                        'select' => 'Pilihan',
                        default => 'Teks',
                    })
                    ->badge(),
                IconColumn::make('is_required')
                    ->label('Wajib Diisi')
                    ->boolean(),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                TextColumn::make('values_count')
                    ->label('Jumlah Nilai')
                    ->counts('values'),
            ])
            ->defaultSort('sort_order')
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipe Nilai')
                    ->options([
                        'text' => 'Teks',
                        'number' => 'Angka',
                        'date' => 'Tanggal',
                        'boolean' => 'Ya / Tidak',
                        'select' => 'Pilihan',
                    ]),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ]);
    }
}

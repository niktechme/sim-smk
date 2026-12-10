<?php

namespace App\Filament\Resources\Teachers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class TeachersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama GTK')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('employee_number')
                    ->label('Nomor Pegawai')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('type_label')
                    ->label('Jenis GTK')
                    ->badge(),
                TextColumn::make('expertiseConcentration.name')
                    ->label('Konsentrasi Keahlian')
                    ->toggleable(),
                TextColumn::make('user.email')
                    ->label('Akun Terkait')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('email')
                    ->label('Surel')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Jenis GTK')
                    ->options([
                        'guru' => 'Guru',
                        'tendik' => 'Tenaga Kependidikan',
                    ]),
                TernaryFilter::make('is_active')->label('Status Aktif'),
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

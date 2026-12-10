<?php

namespace App\Filament\Resources\Subjects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SubjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Mata Pelajaran')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('subject_group_label')
                    ->label('Kelompok')
                    ->badge(),
                TextColumn::make('expertiseConcentration.name')
                    ->label('Konsentrasi Keahlian')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('grade_level')
                    ->label('Tingkat')
                    ->placeholder('Semua')
                    ->toggleable(),
                TextColumn::make('weekly_hours')
                    ->label('Jam/Minggu')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('subject_group')
                    ->label('Kelompok')
                    ->options([
                        'umum' => 'Umum',
                        'kejuruan' => 'Kejuruan',
                    ]),
                SelectFilter::make('grade_level')
                    ->label('Tingkat')
                    ->options([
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
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ]);
    }
}

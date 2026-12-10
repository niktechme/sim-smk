<?php

namespace App\Filament\Resources\ExpertiseConcentrations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ExpertiseConcentrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Konsentrasi Keahlian')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('expertiseProgram.name')
                    ->label('Program Keahlian')
                    ->sortable(),
                TextColumn::make('expertiseProgram.fieldOfExpertise.name')
                    ->label('Bidang Keahlian')
                    ->toggleable(),
                TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('class_groups_count')
                    ->label('Jumlah Rombel')
                    ->counts('classGroups'),
            ])
            ->filters([
                SelectFilter::make('expertise_program_id')
                    ->label('Program Keahlian')
                    ->relationship('expertiseProgram', 'name'),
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

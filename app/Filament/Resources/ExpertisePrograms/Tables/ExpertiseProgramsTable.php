<?php

namespace App\Filament\Resources\ExpertisePrograms\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ExpertiseProgramsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Program Keahlian')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('fieldOfExpertise.name')
                    ->label('Bidang Keahlian')
                    ->sortable(),
                TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('expertise_concentrations_count')
                    ->label('Jumlah Konsentrasi')
                    ->counts('expertiseConcentrations'),
            ])
            ->filters([
                SelectFilter::make('field_of_expertise_id')
                    ->label('Bidang Keahlian')
                    ->relationship('fieldOfExpertise', 'name'),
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

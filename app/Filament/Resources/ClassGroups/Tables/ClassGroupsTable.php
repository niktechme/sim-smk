<?php

namespace App\Filament\Resources\ClassGroups\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ClassGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Rombel')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('grade_level')
                    ->label('Tingkat')
                    ->badge(),
                TextColumn::make('academicYear.name')
                    ->label('Tahun Ajaran')
                    ->sortable(),
                TextColumn::make('expertiseConcentration.name')
                    ->label('Konsentrasi Keahlian')
                    ->toggleable(),
                TextColumn::make('homeroomTeacher.name')
                    ->label('Wali Kelas')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('students_count')
                    ->label('Jumlah Siswa')
                    ->counts('students'),
                TextColumn::make('capacity')
                    ->label('Kapasitas')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('grade_level')
                    ->label('Tingkat')
                    ->options([
                        'X' => 'X',
                        'XI' => 'XI',
                        'XII' => 'XII',
                    ]),
                SelectFilter::make('academic_year_id')
                    ->label('Tahun Ajaran')
                    ->relationship('academicYear', 'name'),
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

<?php

namespace App\Filament\Resources\Teachers\RelationManagers;

use App\Models\ClassGroup;
use App\Models\Semester;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TeachingAssignmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'teachingAssignments';

    protected static ?string $title = 'Tugas Mengajar';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('subject_id')
                    ->label('Mata Pelajaran')
                    ->relationship('subject', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('class_group_id')
                    ->label('Rombel')
                    ->relationship('classGroup', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, $state) {
                        $academicYearId = $state ? ClassGroup::query()->whereKey($state)->value('academic_year_id') : null;

                        $set('academic_year_id', $academicYearId);
                        $set('semester_id', null);
                    }),
                Select::make('academic_year_id')
                    ->label('Tahun Ajaran')
                    ->relationship('academicYear', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('is_closed', false))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('semester_id', null)),
                Select::make('semester_id')
                    ->label('Semester')
                    ->options(fn (Get $get): array => Semester::query()
                        ->where('academic_year_id', $get('academic_year_id'))
                        ->where('is_closed', false)
                        ->orderBy('sequence')
                        ->pluck('name', 'id')
                        ->all())
                    ->searchable()
                    ->preload()
                    ->nullable(),
                TextInput::make('weekly_hours')
                    ->label('Jam Per Minggu')
                    ->numeric()
                    ->minValue(1)
                    ->nullable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('subject.name')
                    ->label('Mata Pelajaran')
                    ->sortable(),
                TextColumn::make('classGroup.name')
                    ->label('Rombel')
                    ->sortable(),
                TextColumn::make('academicYear.name')
                    ->label('Tahun Ajaran')
                    ->sortable(),
                TextColumn::make('semester.name')
                    ->label('Semester')
                    ->placeholder('—'),
                TextColumn::make('weekly_hours')
                    ->label('Jam/Minggu'),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Tugas Mengajar'),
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

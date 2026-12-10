<?php

namespace App\Filament\Resources\TeachingAssignments\Schemas;

use App\Models\ClassGroup;
use App\Models\Semester;
use App\Models\TeachingAssignment;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class TeachingAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('teacher_id')
                    ->label('Guru')
                    ->relationship('teacher', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->rules(function (Get $get, ?TeachingAssignment $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $subjectId = $get('subject_id');
                                $classGroupId = $get('class_group_id');
                                $academicYearId = $get('academic_year_id');
                                $semesterId = $get('semester_id');

                                if (! $value || ! $subjectId || ! $classGroupId || ! $academicYearId) {
                                    return;
                                }

                                $exists = TeachingAssignment::query()
                                    ->where('teacher_id', $value)
                                    ->where('subject_id', $subjectId)
                                    ->where('class_group_id', $classGroupId)
                                    ->where('academic_year_id', $academicYearId)
                                    ->when($semesterId, fn ($query) => $query->where('semester_id', $semesterId), fn ($query) => $query->whereNull('semester_id'))
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Guru ini sudah memiliki tugas mengajar yang sama. Periksa kembali mata pelajaran, rombel, dan semester.');
                                }
                            },
                        ];
                    }),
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
}

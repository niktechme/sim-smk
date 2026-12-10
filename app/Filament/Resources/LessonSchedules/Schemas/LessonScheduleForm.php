<?php

namespace App\Filament\Resources\LessonSchedules\Schemas;

use App\Models\ClassGroup;
use App\Models\LessonSchedule;
use App\Models\Semester;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class LessonScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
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
                    })
                    ->rules(function (Get $get, ?LessonSchedule $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $query = LessonScheduleForm::overlappingSchedules($get, $record);

                                if ($query === null || blank($value)) {
                                    return;
                                }

                                if ($query->where('class_group_id', $value)->exists()) {
                                    $fail('Rombel ini sudah memiliki jadwal lain yang bentrok pada hari dan jam tersebut.');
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
                Select::make('teacher_id')
                    ->label('Guru')
                    ->relationship('teacher', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->rules(function (Get $get, ?LessonSchedule $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $query = LessonScheduleForm::overlappingSchedules($get, $record);

                                if ($query === null || blank($value)) {
                                    return;
                                }

                                if ($query->where('teacher_id', $value)->exists()) {
                                    $fail('Guru ini sudah memiliki jadwal mengajar lain yang bentrok pada hari dan jam tersebut.');
                                }
                            },
                        ];
                    }),
                Select::make('academic_year_id')
                    ->label('Tahun Ajaran')
                    ->relationship('academicYear', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('is_closed', false))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('semester_id', null))
                    ->rules(function (Get $get): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                $classGroupId = $get('class_group_id');

                                if (blank($value) || blank($classGroupId)) {
                                    return;
                                }

                                $classYearId = ClassGroup::query()->whereKey($classGroupId)->value('academic_year_id');

                                if ($classYearId !== null && (int) $classYearId !== (int) $value) {
                                    $fail('Tahun ajaran tidak sesuai dengan rombel yang dipilih.');
                                }
                            },
                        ];
                    }),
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
                Select::make('day_of_week')
                    ->label('Hari')
                    ->options([
                        1 => 'Senin',
                        2 => 'Selasa',
                        3 => 'Rabu',
                        4 => 'Kamis',
                        5 => 'Jumat',
                        6 => 'Sabtu',
                    ])
                    ->required(),
                TimePicker::make('start_time')
                    ->label('Jam Mulai')
                    ->seconds(false)
                    ->required(),
                TimePicker::make('end_time')
                    ->label('Jam Selesai')
                    ->seconds(false)
                    ->required()
                    ->rules(function (Get $get): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                $startTime = $get('start_time');

                                if (blank($value) || blank($startTime)) {
                                    return;
                                }

                                if (Carbon::parse($value)->lessThanOrEqualTo(Carbon::parse($startTime))) {
                                    $fail('Jam selesai harus setelah jam mulai.');
                                }
                            },
                        ];
                    }),
                TextInput::make('room')
                    ->label('Ruang / Bengkel')
                    ->nullable()
                    ->maxLength(255)
                    ->rules(function (Get $get, ?LessonSchedule $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $query = LessonScheduleForm::overlappingSchedules($get, $record);

                                if ($query === null || blank($value)) {
                                    return;
                                }

                                $exists = $query
                                    ->whereRaw('LOWER(TRIM(room)) = ?', [strtolower(trim((string) $value))])
                                    ->exists();

                                if ($exists) {
                                    $fail('Ruang/bengkel ini sudah digunakan jadwal lain pada hari dan jam tersebut.');
                                }
                            },
                        ];
                    })
                    ->columnSpanFull(),
            ]);
    }

    /** @return Builder<LessonSchedule>|null */
    private static function overlappingSchedules(Get $get, ?LessonSchedule $record): ?Builder
    {
        $startTime = $get('start_time');
        $endTime = $get('end_time');
        $dayOfWeek = $get('day_of_week');
        $academicYearId = $get('academic_year_id');

        if (blank($startTime) || blank($endTime) || blank($dayOfWeek) || blank($academicYearId)) {
            return null;
        }

        $semesterId = $get('semester_id');

        return LessonSchedule::query()
            ->where('academic_year_id', $academicYearId)
            ->where('day_of_week', $dayOfWeek)
            ->when(filled($semesterId), fn ($query) => $query->where(
                fn ($semesterQuery) => $semesterQuery->whereNull('semester_id')->orWhere('semester_id', $semesterId),
            ))
            ->where('start_time', '<', Carbon::parse($endTime)->format('H:i:s'))
            ->where('end_time', '>', Carbon::parse($startTime)->format('H:i:s'))
            ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()));
    }
}

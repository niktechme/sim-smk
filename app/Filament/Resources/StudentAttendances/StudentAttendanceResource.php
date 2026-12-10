<?php

namespace App\Filament\Resources\StudentAttendances;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\StudentAttendances\Pages\CreateStudentAttendance;
use App\Filament\Resources\StudentAttendances\Pages\EditStudentAttendance;
use App\Filament\Resources\StudentAttendances\Pages\ListStudentAttendances;
use App\Models\Semester;
use App\Models\StudentAttendance;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StudentAttendanceResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = StudentAttendance::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $modelLabel = 'presensi siswa';

    protected static ?string $pluralModelLabel = 'presensi siswa';

    protected static ?string $navigationLabel = 'Presensi Siswa';

    protected static string|\UnitEnum|null $navigationGroup = 'Presensi & Jurnal';

    protected static ?int $navigationSort = 2;

    protected static function moduleCode(): string
    {
        return 'M04';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('student_id')->label('Siswa')->relationship('student', 'name')->searchable()->preload()->required()
                    ->rules(function (Get $get, ?StudentAttendance $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $date = $get('attendance_date');
                                $subjectId = $get('subject_id');

                                if (! $value || ! $date) {
                                    return;
                                }

                                $exists = StudentAttendance::query()
                                    ->where('student_id', $value)
                                    ->whereDate('attendance_date', $date)
                                    ->when($subjectId, fn ($query) => $query->where('subject_id', $subjectId), fn ($query) => $query->whereNull('subject_id'))
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Siswa ini sudah tercatat presensinya pada tanggal dan mata pelajaran tersebut.');
                                }
                            },
                        ];
                    }),
                Select::make('class_group_id')->label('Rombel')->relationship('classGroup', 'name')->searchable()->preload()->nullable(),
                Select::make('academic_year_id')->label('Tahun Ajaran')->relationship('academicYear', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('is_closed', false))->searchable()->preload()->required()->live(),
                Select::make('semester_id')->label('Semester')
                    ->options(fn (Get $get): array => Semester::query()->where('academic_year_id', $get('academic_year_id'))->orderBy('sequence')->pluck('name', 'id')->all())
                    ->searchable()->preload()->nullable(),
                Select::make('subject_id')->label('Mata Pelajaran (bila per jam)')->relationship('subject', 'name')->searchable()->preload()->nullable(),
                DatePicker::make('attendance_date')->label('Tanggal')->native(false)->required(),
                Select::make('status')->label('Status')->options([
                    'hadir' => 'Hadir',
                    'izin' => 'Izin',
                    'sakit' => 'Sakit',
                    'alpa' => 'Alpa',
                ])->required()->default('hadir'),
                TimePicker::make('arrives_at')->label('Jam Tiba')->seconds(false),
                Select::make('recorded_by_user_id')->label('Dicatat Oleh')->relationship('recordedBy', 'email')->searchable()->preload()->default(fn () => auth()->id())->nullable(),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('attendance_date')->label('Tanggal')->date('d/m/Y')->sortable(),
                TextColumn::make('student.name')->label('Siswa')->searchable()->sortable(),
                TextColumn::make('classGroup.name')->label('Rombel')->placeholder('—'),
                TextColumn::make('subject.name')->label('Mata Pelajaran')->placeholder('—')->toggleable(),
                TextColumn::make('status_label')->label('Status')->badge()->color(fn (string $state): string => match ($state) {
                    'Hadir' => 'success',
                    'Izin' => 'warning',
                    'Sakit' => 'info',
                    default => 'danger',
                }),
                TextColumn::make('arrives_at')->label('Jam Tiba')->placeholder('—'),
            ])
            ->defaultSort('attendance_date', 'desc')
            ->filters([
                SelectFilter::make('status')->label('Status')->options([
                    'hadir' => 'Hadir',
                    'izin' => 'Izin',
                    'sakit' => 'Sakit',
                    'alpa' => 'Alpa',
                ]),
                SelectFilter::make('class_group_id')->label('Rombel')->relationship('classGroup', 'name')->searchable()->preload(),
                SelectFilter::make('academic_year_id')->label('Tahun Ajaran')->relationship('academicYear', 'name'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()->label('Hapus Terpilih')]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudentAttendances::route('/'),
            'create' => CreateStudentAttendance::route('/create'),
            'edit' => EditStudentAttendance::route('/{record}/edit'),
        ];
    }
}

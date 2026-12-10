<?php

namespace App\Filament\Resources\StudentGrades;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\StudentGrades\Pages\CreateStudentGrade;
use App\Filament\Resources\StudentGrades\Pages\EditStudentGrade;
use App\Filament\Resources\StudentGrades\Pages\ListStudentGrades;
use App\Models\Semester;
use App\Models\StudentGrade;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StudentGradeResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = StudentGrade::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $modelLabel = 'nilai siswa';

    protected static ?string $pluralModelLabel = 'nilai siswa';

    protected static ?string $navigationLabel = 'Nilai Siswa';

    protected static string|\UnitEnum|null $navigationGroup = 'Penilaian';

    protected static ?int $navigationSort = 1;

    protected static function moduleCode(): string
    {
        return 'M05';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('student_id')->label('Siswa')->relationship('student', 'name')->searchable()->preload()->required(),
                Select::make('subject_id')->label('Mata Pelajaran')->relationship('subject', 'name')->searchable()->preload()->required(),
                Select::make('class_group_id')->label('Rombel')->relationship('classGroup', 'name')->searchable()->preload()->nullable(),
                Select::make('academic_year_id')->label('Tahun Ajaran')->relationship('academicYear', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('is_closed', false))->searchable()->preload()->required()->live(),
                Select::make('semester_id')->label('Semester')
                    ->options(fn (Get $get): array => Semester::query()->where('academic_year_id', $get('academic_year_id'))->orderBy('sequence')->pluck('name', 'id')->all())
                    ->searchable()->preload()->nullable(),
                Select::make('teacher_id')->label('Guru Penilai')->relationship('teacher', 'name')->searchable()->preload()->nullable(),
                Select::make('type')->label('Jenis Penilaian')->options([
                    'formatif' => 'Formatif',
                    'sumatif' => 'Sumatif',
                    'uts' => 'UTS',
                    'uas' => 'UAS',
                    'proyek' => 'Proyek',
                ])->required()->default('sumatif'),
                TextInput::make('score')->label('Nilai')->numeric()->minValue(0)->maxValue(100)->required(),
                DatePicker::make('assessed_at')->label('Tanggal Penilaian')->native(false),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label('Siswa')->searchable()->sortable(),
                TextColumn::make('subject.name')->label('Mata Pelajaran')->searchable()->sortable(),
                TextColumn::make('type')->label('Jenis')->badge(),
                TextColumn::make('score')->label('Nilai')->sortable(),
                TextColumn::make('classGroup.name')->label('Rombel')->placeholder('—')->toggleable(),
                TextColumn::make('academicYear.name')->label('Tahun Ajaran')->toggleable(),
                TextColumn::make('assessed_at')->label('Tanggal')->date('d/m/Y')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('subject_id')->label('Mata Pelajaran')->relationship('subject', 'name')->searchable()->preload(),
                SelectFilter::make('class_group_id')->label('Rombel')->relationship('classGroup', 'name')->searchable()->preload(),
                SelectFilter::make('academic_year_id')->label('Tahun Ajaran')->relationship('academicYear', 'name'),
                SelectFilter::make('type')->label('Jenis Penilaian')->options([
                    'formatif' => 'Formatif',
                    'sumatif' => 'Sumatif',
                    'uts' => 'UTS',
                    'uas' => 'UAS',
                    'proyek' => 'Proyek',
                ]),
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
            'index' => ListStudentGrades::route('/'),
            'create' => CreateStudentGrade::route('/create'),
            'edit' => EditStudentGrade::route('/{record}/edit'),
        ];
    }
}

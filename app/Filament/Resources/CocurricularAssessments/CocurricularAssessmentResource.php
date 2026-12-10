<?php

namespace App\Filament\Resources\CocurricularAssessments;

use App\Filament\Resources\CocurricularAssessments\Pages\CreateCocurricularAssessment;
use App\Filament\Resources\CocurricularAssessments\Pages\EditCocurricularAssessment;
use App\Filament\Resources\CocurricularAssessments\Pages\ListCocurricularAssessments;
use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Models\CocurricularAssessment;
use App\Models\CocurricularDimension;
use App\Models\Semester;
use BackedEnum;
use Closure;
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

class CocurricularAssessmentResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = CocurricularAssessment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static ?string $modelLabel = 'penilaian kokurikuler';

    protected static ?string $pluralModelLabel = 'penilaian kokurikuler';

    protected static ?string $navigationLabel = 'Penilaian Kokurikuler';

    protected static string|\UnitEnum|null $navigationGroup = 'Penilaian';

    protected static ?int $navigationSort = 3;

    protected static function moduleCode(): string
    {
        return 'M05';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('student_id')->label('Siswa')->relationship('student', 'name')->searchable()->preload()->required()
                    ->rules(function (Get $get, ?CocurricularAssessment $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $dimensionId = $get('cocurricular_dimension_id');
                                $academicYearId = $get('academic_year_id');
                                $semesterId = $get('semester_id');

                                if (! $value || ! $dimensionId || ! $academicYearId) {
                                    return;
                                }

                                $exists = CocurricularAssessment::query()
                                    ->where('student_id', $value)
                                    ->where('cocurricular_dimension_id', $dimensionId)
                                    ->where('academic_year_id', $academicYearId)
                                    ->when($semesterId, fn ($query) => $query->where('semester_id', $semesterId), fn ($query) => $query->whereNull('semester_id'))
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Siswa ini sudah memiliki penilaian untuk dimensi, tahun ajaran, dan semester tersebut.');
                                }
                            },
                        ];
                    }),
                Select::make('cocurricular_dimension_id')->label('Dimensi Kokurikuler')->relationship('dimension', 'name')->searchable()->preload()->required(),
                Select::make('academic_year_id')->label('Tahun Ajaran')->relationship('academicYear', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('is_closed', false))->searchable()->preload()->required()->live(),
                Select::make('semester_id')->label('Semester')
                    ->options(fn (Get $get): array => Semester::query()->where('academic_year_id', $get('academic_year_id'))->orderBy('sequence')->pluck('name', 'id')->all())
                    ->searchable()->preload()->nullable(),
                Select::make('predicate')->label('Predikat')
                    ->options(function (Get $get): array {
                        $dimensionId = $get('cocurricular_dimension_id');
                        $dimension = $dimensionId ? CocurricularDimension::query()->find((int) $dimensionId) : null;
                        $levels = $dimension !== null && $dimension->rubric_levels !== null
                            ? $dimension->rubric_levels
                            : ['Sangat Baik', 'Baik', 'Cukup', 'Perlu Bimbingan'];

                        return collect($levels)->mapWithKeys(fn (string $level): array => [$level => $level])->all();
                    })
                    ->nullable(),
                TextInput::make('score')->label('Nilai')->numeric()->minValue(0)->maxValue(100)->nullable(),
                DatePicker::make('assessed_at')->label('Tanggal Penilaian')->native(false),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label('Siswa')->searchable()->sortable(),
                TextColumn::make('dimension.name')->label('Dimensi')->sortable(),
                TextColumn::make('predicate')->label('Predikat')->placeholder('—')->badge(),
                TextColumn::make('score')->label('Nilai'),
                TextColumn::make('academicYear.name')->label('Tahun Ajaran')->toggleable(),
                TextColumn::make('assessed_at')->label('Tanggal')->date('d/m/Y')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('cocurricular_dimension_id')->label('Dimensi')->relationship('dimension', 'name')->searchable()->preload(),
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
            'index' => ListCocurricularAssessments::route('/'),
            'create' => CreateCocurricularAssessment::route('/create'),
            'edit' => EditCocurricularAssessment::route('/{record}/edit'),
        ];
    }
}

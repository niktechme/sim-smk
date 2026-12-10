<?php

namespace App\Filament\Resources\PklPlacements;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\PklPlacements\Pages\CreatePklPlacement;
use App\Filament\Resources\PklPlacements\Pages\EditPklPlacement;
use App\Filament\Resources\PklPlacements\Pages\ListPklPlacements;
use App\Models\Partnership;
use App\Models\PklPlacement;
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
use Illuminate\Support\Carbon;

class PklPlacementResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = PklPlacement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $modelLabel = 'penempatan PKL';

    protected static ?string $pluralModelLabel = 'penempatan PKL';

    protected static ?string $navigationLabel = 'Penempatan PKL';

    protected static string|\UnitEnum|null $navigationGroup = 'PKL';

    protected static ?int $navigationSort = 3;

    protected static function moduleCode(): string
    {
        return 'M03';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('student_id')->label('Siswa')->relationship('student', 'name')->searchable()->preload()->required()
                    ->rules(function (Get $get, ?PklPlacement $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $startsOn = $get('starts_on');

                                if (blank($value) || blank($startsOn)) {
                                    return;
                                }

                                $endsOn = $get('ends_on') ?: '9999-12-31';

                                $exists = PklPlacement::query()
                                    ->where('student_id', $value)
                                    ->where('status', '!=', 'dibatalkan')
                                    ->where(fn ($query) => $query->whereNull('starts_on')->orWhereDate('starts_on', '<=', $endsOn))
                                    ->where(fn ($query) => $query->whereNull('ends_on')->orWhereDate('ends_on', '>=', $startsOn))
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Siswa ini sudah memiliki penempatan PKL lain yang bentrok pada rentang tanggal tersebut.');
                                }
                            },
                        ];
                    }),
                Select::make('industry_id')->label('Industri / DUDIKA')->relationship('industry', 'name')->searchable()->preload()->required()->live(),
                Select::make('partnership_id')->label('Dokumen Kerja Sama')
                    ->options(fn (Get $get): array => Partnership::query()
                        ->where('industry_id', $get('industry_id'))
                        ->orderBy('title')
                        ->pluck('title', 'id')
                        ->all())
                    ->searchable()->preload()->nullable(),
                Select::make('school_supervisor_teacher_id')->label('Guru Pembimbing Sekolah')->relationship('schoolSupervisorTeacher', 'name')->searchable()->preload()->nullable(),
                Select::make('academic_year_id')->label('Tahun Ajaran')->relationship('academicYear', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('is_closed', false))->searchable()->preload()->required()->live(),
                Select::make('semester_id')->label('Semester')
                    ->options(fn (Get $get): array => Semester::query()
                        ->where('academic_year_id', $get('academic_year_id'))
                        ->orderBy('sequence')
                        ->pluck('name', 'id')
                        ->all())
                    ->searchable()->preload()->nullable(),
                TextInput::make('industry_supervisor_name')->label('Pembimbing Industri')->nullable()->maxLength(255),
                TextInput::make('industry_supervisor_phone')->label('Telepon Pembimbing Industri')->tel()->nullable()->maxLength(255),
                DatePicker::make('starts_on')->label('Mulai PKL')->native(false),
                DatePicker::make('ends_on')->label('Selesai PKL')->native(false)
                    ->rules(function (Get $get): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                $startsOn = $get('starts_on');

                                if (blank($value) || blank($startsOn)) {
                                    return;
                                }

                                if (Carbon::parse($value)->lt(Carbon::parse($startsOn))) {
                                    $fail('Tanggal selesai PKL harus sama dengan atau setelah tanggal mulai PKL.');
                                }
                            },
                        ];
                    }),
                Select::make('status')->label('Status')->options([
                    'persiapan' => 'Persiapan',
                    'berlangsung' => 'Berlangsung',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                ])->required()->default('persiapan'),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label('Siswa')->searchable()->sortable(),
                TextColumn::make('industry.name')->label('Industri')->searchable()->sortable(),
                TextColumn::make('schoolSupervisorTeacher.name')->label('Guru Pembimbing')->placeholder('—')->toggleable(),
                TextColumn::make('academicYear.name')->label('Tahun Ajaran')->toggleable(),
                TextColumn::make('status_label')->label('Status')->badge(),
                TextColumn::make('starts_on')->label('Mulai')->date('d/m/Y')->toggleable(),
                TextColumn::make('ends_on')->label('Selesai')->date('d/m/Y')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options([
                    'persiapan' => 'Persiapan',
                    'berlangsung' => 'Berlangsung',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                ]),
                SelectFilter::make('industry_id')->label('Industri')->relationship('industry', 'name')->searchable()->preload(),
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
            'index' => ListPklPlacements::route('/'),
            'create' => CreatePklPlacement::route('/create'),
            'edit' => EditPklPlacement::route('/{record}/edit'),
        ];
    }
}

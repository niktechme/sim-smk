<?php

namespace App\Filament\Resources\TeachingJournals;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\TeachingJournals\Pages\CreateTeachingJournal;
use App\Filament\Resources\TeachingJournals\Pages\EditTeachingJournal;
use App\Filament\Resources\TeachingJournals\Pages\ListTeachingJournals;
use App\Models\ClassGroup;
use App\Models\Semester;
use App\Models\TeachingJournal;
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
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class TeachingJournalResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = TeachingJournal::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $modelLabel = 'jurnal mengajar';

    protected static ?string $pluralModelLabel = 'jurnal mengajar';

    protected static ?string $navigationLabel = 'Jurnal Mengajar';

    protected static string|\UnitEnum|null $navigationGroup = 'Presensi & Jurnal';

    protected static ?int $navigationSort = 4;

    protected static function moduleCode(): string
    {
        return 'M04';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('teacher_id')->label('Guru')->relationship('teacher', 'name')->searchable()->preload()->required(),
                Select::make('subject_id')->label('Mata Pelajaran')->relationship('subject', 'name')->searchable()->preload()->required(),
                Select::make('class_group_id')->label('Rombel')->relationship('classGroup', 'name')->searchable()->preload()->required()->live()
                    ->afterStateUpdated(function (Set $set, $state) {
                        $set('academic_year_id', $state ? ClassGroup::query()->whereKey($state)->value('academic_year_id') : null);
                        $set('semester_id', null);
                    }),
                Select::make('academic_year_id')->label('Tahun Ajaran')->relationship('academicYear', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('is_closed', false))->searchable()->preload()->required()->live()
                    ->afterStateUpdated(fn (Set $set) => $set('semester_id', null)),
                Select::make('semester_id')->label('Semester')
                    ->options(fn (Get $get): array => Semester::query()->where('academic_year_id', $get('academic_year_id'))->orderBy('sequence')->pluck('name', 'id')->all())
                    ->searchable()->preload()->nullable(),
                DatePicker::make('journal_date')->label('Tanggal')->native(false)->required(),
                TimePicker::make('starts_at')->label('Jam Mulai')->seconds(false),
                TimePicker::make('ends_at')->label('Jam Selesai')->seconds(false)
                    ->rules(function (Get $get): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                $startsAt = $get('starts_at');

                                if (blank($value) || blank($startsAt)) {
                                    return;
                                }

                                if (Carbon::parse($value)->lessThanOrEqualTo(Carbon::parse($startsAt))) {
                                    $fail('Jam selesai harus setelah jam mulai.');
                                }
                            },
                        ];
                    }),
                Textarea::make('material')->label('Materi yang Disampaikan')->rows(3)->required()->columnSpanFull(),
                Textarea::make('activities')->label('Aktivitas / Catatan Pembelajaran')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('journal_date')->label('Tanggal')->date('d/m/Y')->sortable(),
                TextColumn::make('teacher.name')->label('Guru')->searchable()->sortable(),
                TextColumn::make('subject.name')->label('Mata Pelajaran')->searchable(),
                TextColumn::make('classGroup.name')->label('Rombel'),
                TextColumn::make('material')->label('Materi')->limit(50),
                TextColumn::make('starts_at')->label('Mulai')->toggleable(),
                TextColumn::make('ends_at')->label('Selesai')->toggleable(),
            ])
            ->defaultSort('journal_date', 'desc')
            ->filters([
                SelectFilter::make('teacher_id')->label('Guru')->relationship('teacher', 'name')->searchable()->preload(),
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
            'index' => ListTeachingJournals::route('/'),
            'create' => CreateTeachingJournal::route('/create'),
            'edit' => EditTeachingJournal::route('/{record}/edit'),
        ];
    }
}

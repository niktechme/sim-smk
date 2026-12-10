<?php

namespace App\Filament\Resources\CompetencyTests;

use App\Filament\Resources\CompetencyTests\Pages\CreateCompetencyTest;
use App\Filament\Resources\CompetencyTests\Pages\EditCompetencyTest;
use App\Filament\Resources\CompetencyTests\Pages\ListCompetencyTests;
use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Models\CompetencyTest;
use App\Models\Semester;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class CompetencyTestResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = CompetencyTest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $modelLabel = 'jadwal uji kompetensi';

    protected static ?string $pluralModelLabel = 'jadwal uji kompetensi';

    protected static ?string $navigationLabel = 'Jadwal UKK';

    protected static string|\UnitEnum|null $navigationGroup = 'Uji Kompetensi';

    protected static ?int $navigationSort = 3;

    protected static function moduleCode(): string
    {
        return 'M07';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('competency_scheme_id')->label('Skema Uji Kompetensi')->relationship('scheme', 'name')->searchable()->preload()->required()->columnSpanFull(),
                Select::make('academic_year_id')->label('Tahun Ajaran')->relationship('academicYear', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('is_closed', false))->searchable()->preload()->required()->live(),
                Select::make('semester_id')->label('Semester')
                    ->options(fn (Get $get): array => Semester::query()->where('academic_year_id', $get('academic_year_id'))->orderBy('sequence')->pluck('name', 'id')->all())
                    ->searchable()->preload()->nullable(),
                DatePicker::make('starts_on')->label('Tanggal Mulai')->native(false),
                DatePicker::make('ends_on')->label('Tanggal Selesai')->native(false)
                    ->rules(function (Get $get): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                $startsOn = $get('starts_on');

                                if (blank($value) || blank($startsOn)) {
                                    return;
                                }

                                if (Carbon::parse($value)->lt(Carbon::parse($startsOn))) {
                                    $fail('Tanggal selesai harus sama dengan atau setelah tanggal mulai.');
                                }
                            },
                        ];
                    }),
                TextInput::make('location')->label('Lokasi Uji')->nullable()->maxLength(255)
                    ->rules(function (Get $get, ?CompetencyTest $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $startsOn = $get('starts_on');
                                $endsOn = $get('ends_on');

                                if (blank($value) || blank($startsOn) || blank($endsOn)) {
                                    return;
                                }

                                $exists = CompetencyTest::query()
                                    ->whereRaw('LOWER(TRIM(location)) = ?', [strtolower(trim((string) $value))])
                                    ->where(fn ($query) => $query->whereNull('starts_on')->orWhereDate('starts_on', '<=', $endsOn))
                                    ->where(fn ($query) => $query->whereNull('ends_on')->orWhereDate('ends_on', '>=', $startsOn))
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Lokasi ini sudah digunakan jadwal uji kompetensi lain pada rentang tanggal tersebut.');
                                }
                            },
                        ];
                    }),
                TextInput::make('quota')->label('Kuota Peserta')->numeric()->minValue(1)->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('scheme.name')->label('Skema')->searchable()->sortable(),
                TextColumn::make('academicYear.name')->label('Tahun Ajaran'),
                TextColumn::make('starts_on')->label('Mulai')->date('d/m/Y'),
                TextColumn::make('ends_on')->label('Selesai')->date('d/m/Y'),
                TextColumn::make('location')->label('Lokasi')->placeholder('—')->toggleable(),
                TextColumn::make('quota')->label('Kuota')->placeholder('—'),
                TextColumn::make('participants_count')->label('Jumlah Peserta')->counts('participants'),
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
            'index' => ListCompetencyTests::route('/'),
            'create' => CreateCompetencyTest::route('/create'),
            'edit' => EditCompetencyTest::route('/{record}/edit'),
        ];
    }
}

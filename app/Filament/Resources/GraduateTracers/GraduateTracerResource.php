<?php

namespace App\Filament\Resources\GraduateTracers;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\GraduateTracers\Pages\CreateGraduateTracer;
use App\Filament\Resources\GraduateTracers\Pages\EditGraduateTracer;
use App\Filament\Resources\GraduateTracers\Pages\ListGraduateTracers;
use App\Models\GraduateTracer;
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

class GraduateTracerResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = GraduateTracer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlass;

    protected static ?string $modelLabel = 'penelusuran tamatan';

    protected static ?string $pluralModelLabel = 'penelusuran tamatan';

    protected static ?string $navigationLabel = 'Penelusuran Tamatan';

    protected static string|\UnitEnum|null $navigationGroup = 'BKK & Tamatan';

    protected static ?int $navigationSort = 3;

    protected static function moduleCode(): string
    {
        return 'M06';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('student_id')->label('Alumni (Siswa)')->relationship('student', 'name')->searchable()->preload()->required()
                    ->rules(function (Get $get, ?GraduateTracer $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $graduationYear = $get('graduation_year');

                                if (! $value || ! $graduationYear) {
                                    return;
                                }

                                $exists = GraduateTracer::query()
                                    ->where('student_id', $value)
                                    ->where('graduation_year', $graduationYear)
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Siswa ini sudah memiliki catatan penelusuran tamatan pada tahun lulus tersebut.');
                                }
                            },
                        ];
                    }),
                TextInput::make('graduation_year')->label('Tahun Lulus')->numeric()->minValue(1990)->maxValue(2100)->required(),
                Select::make('employment_status')->label('Status Setelah Lulus')->options([
                    'bekerja' => 'Bekerja',
                    'kuliah' => 'Melanjutkan Studi',
                    'wiraswasta' => 'Berwirausaha',
                    'belum_bekerja' => 'Belum Bekerja',
                ])->required(),
                TextInput::make('employer_name')->label('Nama Pemberi Kerja')->nullable()->maxLength(255),
                TextInput::make('study_institution')->label('Perguruan Tinggi')->nullable()->maxLength(255),
                TextInput::make('salary_range')->label('Kisaran Gaji')->nullable()->maxLength(255),
                DatePicker::make('surveyed_at')->label('Tanggal Survei')->native(false),
                Textarea::make('notes')->label('Catatan Survei')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label('Alumni')->searchable()->sortable(),
                TextColumn::make('graduation_year')->label('Tahun Lulus')->sortable(),
                TextColumn::make('employment_status_label')->label('Status')->badge(),
                TextColumn::make('employer_name')->label('Pemberi Kerja')->placeholder('—')->toggleable(),
                TextColumn::make('study_institution')->label('Perguruan Tinggi')->placeholder('—')->toggleable(),
                TextColumn::make('surveyed_at')->label('Tanggal Survei')->date('d/m/Y')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('employment_status')->label('Status')->options([
                    'bekerja' => 'Bekerja',
                    'kuliah' => 'Melanjutkan Studi',
                    'wiraswasta' => 'Berwirausaha',
                    'belum_bekerja' => 'Belum Bekerja',
                ]),
                SelectFilter::make('graduation_year')->label('Tahun Lulus')->options(fn (): array => GraduateTracer::query()->distinct()->orderByDesc('graduation_year')->pluck('graduation_year', 'graduation_year')->all()),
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
            'index' => ListGraduateTracers::route('/'),
            'create' => CreateGraduateTracer::route('/create'),
            'edit' => EditGraduateTracer::route('/{record}/edit'),
        ];
    }
}

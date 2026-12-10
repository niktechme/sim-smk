<?php

namespace App\Filament\Resources\CompetencyTestParticipants;

use App\Filament\Resources\CompetencyTestParticipants\Pages\CreateCompetencyTestParticipant;
use App\Filament\Resources\CompetencyTestParticipants\Pages\EditCompetencyTestParticipant;
use App\Filament\Resources\CompetencyTestParticipants\Pages\ListCompetencyTestParticipants;
use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Models\CompetencyTestParticipant;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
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

class CompetencyTestParticipantResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = CompetencyTestParticipant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $modelLabel = 'peserta uji kompetensi';

    protected static ?string $pluralModelLabel = 'peserta uji kompetensi';

    protected static ?string $navigationLabel = 'Peserta UKK';

    protected static string|\UnitEnum|null $navigationGroup = 'Uji Kompetensi';

    protected static ?int $navigationSort = 4;

    protected static function moduleCode(): string
    {
        return 'M07';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('competency_test_id')->label('Jadwal Uji Kompetensi')->relationship('competencyTest', 'id')->searchable()->preload()->required()->columnSpanFull(),
                Select::make('student_id')->label('Siswa Peserta')->relationship('student', 'name')->searchable()->preload()->required()
                    ->rules(function (Get $get, ?CompetencyTestParticipant $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $testId = $get('competency_test_id');

                                if (! $value || ! $testId) {
                                    return;
                                }

                                $exists = CompetencyTestParticipant::query()
                                    ->where('competency_test_id', $testId)
                                    ->where('student_id', $value)
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Siswa ini sudah terdaftar sebagai peserta pada jadwal uji kompetensi tersebut.');
                                }
                            },
                        ];
                    }),
                Select::make('assessor_id')->label('Asesor Penguji')->relationship('assessor', 'name')->searchable()->preload()->nullable(),
                Select::make('result_status')->label('Hasil Uji')->options([
                    'belum_uji' => 'Belum Uji',
                    'lulus' => 'Lulus',
                    'tidak_lulus' => 'Tidak Lulus',
                ])->required()->default('belum_uji'),
                TextInput::make('score')->label('Nilai')->numeric()->minValue(0)->maxValue(100)->nullable(),
                TextInput::make('certificate_number')->label('Nomor Sertifikat')->nullable()->maxLength(255),
                FileUpload::make('certificate_path')->label('Arsip Sertifikat')->disk('local')->directory('sertifikat-ukkk')->acceptedFileTypes(['application/pdf'])->nullable()->columnSpanFull(),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label('Siswa')->searchable()->sortable(),
                TextColumn::make('competencyTest.scheme.name')->label('Skema')->toggleable(),
                TextColumn::make('assessor.name')->label('Asesor')->placeholder('—')->toggleable(),
                TextColumn::make('result_status_label')->label('Hasil')->badge()->color(fn (string $state): string => match ($state) {
                    'Lulus' => 'success',
                    'Tidak Lulus' => 'danger',
                    default => 'gray',
                }),
                TextColumn::make('score')->label('Nilai')->placeholder('—'),
                TextColumn::make('certificate_number')->label('Nomor Sertifikat')->placeholder('—')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('result_status')->label('Hasil Uji')->options([
                    'belum_uji' => 'Belum Uji',
                    'lulus' => 'Lulus',
                    'tidak_lulus' => 'Tidak Lulus',
                ]),
                SelectFilter::make('competency_test_id')->label('Jadwal Uji')->relationship('competencyTest', 'id'),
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
            'index' => ListCompetencyTestParticipants::route('/'),
            'create' => CreateCompetencyTestParticipant::route('/create'),
            'edit' => EditCompetencyTestParticipant::route('/{record}/edit'),
        ];
    }
}

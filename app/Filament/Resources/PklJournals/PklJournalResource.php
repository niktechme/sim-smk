<?php

namespace App\Filament\Resources\PklJournals;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\PklJournals\Pages\CreatePklJournal;
use App\Filament\Resources\PklJournals\Pages\EditPklJournal;
use App\Filament\Resources\PklJournals\Pages\ListPklJournals;
use App\Models\PklJournal;
use App\Models\PklPlacement;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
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

class PklJournalResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = PklJournal::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $modelLabel = 'jurnal PKL';

    protected static ?string $pluralModelLabel = 'jurnal PKL';

    protected static ?string $navigationLabel = 'Jurnal PKL';

    protected static string|\UnitEnum|null $navigationGroup = 'PKL';

    protected static ?int $navigationSort = 4;

    protected static function moduleCode(): string
    {
        return 'M03';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('pkl_placement_id')->label('Penempatan PKL')
                    ->options(fn (): array => PklPlacement::query()
                        ->with('student')
                        ->get()
                        ->mapWithKeys(fn ($placement): array => [$placement->id => $placement->student->name.' — '.$placement->id])
                        ->all())
                    ->searchable()->preload()->required()->columnSpanFull()
                    ->rules(function (Get $get, ?PklJournal $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $date = $get('journal_date');

                                if (! $value || ! $date) {
                                    return;
                                }

                                $exists = PklJournal::query()
                                    ->where('pkl_placement_id', $value)
                                    ->whereDate('journal_date', $date)
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Penempatan PKL ini sudah memiliki jurnal pada tanggal tersebut.');
                                }
                            },
                        ];
                    }),
                DatePicker::make('journal_date')->label('Tanggal Jurnal')->native(false)->required(),
                TextInput::make('location_name')->label('Lokasi Kegiatan')->nullable()->maxLength(255),
                TextInput::make('latitude')->label('Garis Lintang')->numeric()->step(0.0000001)->nullable(),
                TextInput::make('longitude')->label('Garis Bujur')->numeric()->step(0.0000001)->nullable(),
                FileUpload::make('photo_path')->label('Foto Kegiatan')->disk('local')->directory('jurnal-pkl')->image()->nullable()->columnSpanFull(),
                Textarea::make('activities')->label('Kegiatan Harian')->rows(4)->required()->columnSpanFull(),
                Select::make('industry_validation_status')->label('Validasi Industri')->options([
                    'menunggu' => 'Menunggu',
                    'divalidasi' => 'Divalidasi',
                    'ditolak' => 'Ditolak',
                ])->default('menunggu'),
                Select::make('school_validation_status')->label('Validasi Sekolah')->options([
                    'menunggu' => 'Menunggu',
                    'divalidasi' => 'Divalidasi',
                    'ditolak' => 'Ditolak',
                ])->default('menunggu'),
                Textarea::make('industry_notes')->label('Catatan Industri')->rows(3)->nullable(),
                Textarea::make('school_notes')->label('Catatan Sekolah')->rows(3)->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('journal_date')->label('Tanggal')->date('d/m/Y')->sortable(),
                TextColumn::make('placement.student.name')->label('Siswa')->searchable()->sortable(),
                TextColumn::make('placement.industry.name')->label('Industri')->searchable()->toggleable(),
                TextColumn::make('activities')->label('Kegiatan')->limit(50),
                TextColumn::make('industry_validation_status')->label('Validasi Industri')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'divalidasi' => 'success',
                        'ditolak' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('school_validation_status')->label('Validasi Sekolah')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'divalidasi' => 'success',
                        'ditolak' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('journal_date', 'desc')
            ->filters([
                SelectFilter::make('industry_validation_status')->label('Validasi Industri')->options([
                    'menunggu' => 'Menunggu',
                    'divalidasi' => 'Divalidasi',
                    'ditolak' => 'Ditolak',
                ]),
                SelectFilter::make('pkl_placement_id')->label('Penempatan')->relationship('placement', 'id'),
            ])
            ->recordActions([
                Action::make('tautanValidasi')
                    ->label('Tautan Validasi')
                    ->icon(Heroicon::OutlinedLink)
                    ->url(fn (PklJournal $record): ?string => $record->validationUrl())
                    ->openUrlInNewTab()
                    ->visible(fn (PklJournal $record): bool => filled($record->validation_token)),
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
            'index' => ListPklJournals::route('/'),
            'create' => CreatePklJournal::route('/create'),
            'edit' => EditPklJournal::route('/{record}/edit'),
        ];
    }
}

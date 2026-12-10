<?php

namespace App\Filament\Resources\ToolLoans;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\ToolLoans\Pages\CreateToolLoan;
use App\Filament\Resources\ToolLoans\Pages\EditToolLoan;
use App\Filament\Resources\ToolLoans\Pages\ListToolLoans;
use App\Models\ToolLoan;
use App\Models\WorkshopTool;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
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
use Illuminate\Support\Carbon;

class ToolLoanResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = ToolLoan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $modelLabel = 'peminjaman alat';

    protected static ?string $pluralModelLabel = 'peminjaman alat';

    protected static ?string $navigationLabel = 'Peminjaman Alat';

    protected static string|\UnitEnum|null $navigationGroup = 'Bengkel & Lab';

    protected static ?int $navigationSort = 3;

    protected static function moduleCode(): string
    {
        return 'M08';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('workshop_tool_id')->label('Alat')->relationship('tool', 'name')->searchable()->preload()->required()->columnSpanFull()
                    ->rules(function (Get $get, ?ToolLoan $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $borrowedAt = $get('borrowed_at');

                                if (blank($value) || blank($borrowedAt)) {
                                    return;
                                }

                                $tool = WorkshopTool::query()->whereKey($value)->first();

                                if (! $tool) {
                                    return;
                                }

                                $start = Carbon::parse($borrowedAt);
                                $end = Carbon::parse($get('returned_at') ?? $get('due_at') ?? $borrowedAt);

                                $activeCount = ToolLoan::query()
                                    ->where('workshop_tool_id', $tool->getKey())
                                    ->where('status', '!=', 'kembali')
                                    ->whereNull('returned_at')
                                    ->where(fn ($query) => $query->whereNull('borrowed_at')->orWhere('borrowed_at', '<=', $end))
                                    ->where(fn ($query) => $query->whereNull('due_at')->orWhere('due_at', '>=', $start))
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->count();

                                if ($activeCount >= (int) $tool->quantity) {
                                    $fail("Alat ini sedang dipinjam semua pada periode tersebut (terpinjam {$activeCount} dari {$tool->quantity}).");
                                }
                            },
                        ];
                    }),
                Select::make('borrower_type')->label('Jenis Peminjam')->options([
                    'siswa' => 'Siswa',
                    'guru' => 'Guru',
                ])->required()->default('siswa'),
                Select::make('student_id')->label('Siswa Peminjam')->relationship('student', 'name')->searchable()->preload()->nullable(),
                Select::make('teacher_id')->label('Guru Peminjam')->relationship('teacher', 'name')->searchable()->preload()->nullable(),
                TextInput::make('borrower_name')->label('Nama Peminjam Lainnya')->nullable()->maxLength(255)
                    ->helperText('Isi bila peminjam bukan siswa/guru di atas.'),
                DateTimePicker::make('borrowed_at')->label('Tanggal Pinjam'),
                DateTimePicker::make('due_at')->label('Batas Kembali')
                    ->rules(function (Get $get): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                $borrowedAt = $get('borrowed_at');

                                if (blank($value) || blank($borrowedAt)) {
                                    return;
                                }

                                if (Carbon::parse($value)->lt(Carbon::parse($borrowedAt))) {
                                    $fail('Batas kembali harus sama dengan atau setelah tanggal pinjam.');
                                }
                            },
                        ];
                    }),
                DateTimePicker::make('returned_at')->label('Tanggal Kembali')
                    ->rules(function (Get $get): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                $borrowedAt = $get('borrowed_at');

                                if (blank($value) || blank($borrowedAt)) {
                                    return;
                                }

                                if (Carbon::parse($value)->lt(Carbon::parse($borrowedAt))) {
                                    $fail('Tanggal kembali harus sama dengan atau setelah tanggal pinjam.');
                                }
                            },
                        ];
                    }),
                TextInput::make('condition_on_return')->label('Kondisi Saat Kembali')->nullable()->maxLength(255),
                Select::make('status')->label('Status')->options([
                    'dipinjam' => 'Dipinjam',
                    'kembali' => 'Kembali',
                    'terlambat' => 'Terlambat',
                ])->required()->default('dipinjam'),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tool.name')->label('Alat')->searchable()->sortable(),
                TextColumn::make('student.name')->label('Siswa')->placeholder('—')->toggleable(),
                TextColumn::make('teacher.name')->label('Guru')->placeholder('—')->toggleable(),
                TextColumn::make('borrower_name')->label('Peminjam Lainnya')->placeholder('—')->toggleable(),
                TextColumn::make('borrowed_at')->label('Tanggal Pinjam')->dateTime('d/m/Y H:i'),
                TextColumn::make('due_at')->label('Batas Kembali')->dateTime('d/m/Y H:i'),
                TextColumn::make('returned_at')->label('Tanggal Kembali')->dateTime('d/m/Y H:i')->placeholder('Belum kembali'),
                TextColumn::make('is_overdue')->label('Terlambat')->formatStateUsing(fn (bool $state): string => $state ? 'Ya' : 'Tidak')->badge()->color(fn (bool $state): string => $state ? 'danger' : 'gray'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options([
                    'dipinjam' => 'Dipinjam',
                    'kembali' => 'Kembali',
                    'terlambat' => 'Terlambat',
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
            'index' => ListToolLoans::route('/'),
            'create' => CreateToolLoan::route('/create'),
            'edit' => EditToolLoan::route('/{record}/edit'),
        ];
    }
}

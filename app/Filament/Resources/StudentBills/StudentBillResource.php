<?php

namespace App\Filament\Resources\StudentBills;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\StudentBills\Pages\CreateStudentBill;
use App\Filament\Resources\StudentBills\Pages\EditStudentBill;
use App\Filament\Resources\StudentBills\Pages\ListStudentBills;
use App\Filament\Resources\StudentBills\RelationManagers\PaymentsRelationManager;
use App\Models\ClassGroup;
use App\Models\FeeType;
use App\Models\StudentBill;
use App\Services\StudentBillingService;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StudentBillResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = StudentBill::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedReceiptPercent;

    protected static ?string $modelLabel = 'tagihan siswa';

    protected static ?string $pluralModelLabel = 'tagihan siswa';

    protected static ?string $navigationLabel = 'Tagihan Siswa';

    protected static string|\UnitEnum|null $navigationGroup = 'Keuangan Siswa';

    protected static ?int $navigationSort = 2;

    protected static function moduleCode(): string
    {
        return 'M10';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('student_id')->label('Siswa')->relationship('student', 'name')->searchable()->preload()->required()
                    ->rules(function (Get $get, ?StudentBill $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $feeTypeId = $get('fee_type_id');
                                $academicYearId = $get('academic_year_id');

                                if (! $value || ! $feeTypeId || ! $academicYearId) {
                                    return;
                                }

                                $exists = StudentBill::query()
                                    ->where('student_id', $value)
                                    ->where('fee_type_id', $feeTypeId)
                                    ->where('academic_year_id', $academicYearId)
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Siswa ini sudah memiliki tagihan untuk jenis biaya dan tahun ajaran tersebut.');
                                }
                            },
                        ];
                    }),
                Select::make('fee_type_id')->label('Jenis Biaya')->relationship('feeType', 'name')->searchable()->preload()->nullable(),
                Select::make('academic_year_id')->label('Tahun Ajaran')->relationship('academicYear', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('is_closed', false))->searchable()->preload()->required(),
                TextInput::make('description')->label('Keterangan Tagihan')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('amount')->label('Jumlah Tagihan')->numeric()->minValue(0)->step(0.01)->required(),
                DatePicker::make('due_date')->label('Jatuh Tempo')->native(false),
                Select::make('status')->label('Status')->options([
                    'belum_lunas' => 'Belum Lunas',
                    'lunas' => 'Lunas',
                ])->required()->default('belum_lunas')->disabled()
                    ->helperText('Status diperbarui otomatis dari pembayaran siswa.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label('Siswa')->searchable()->sortable(),
                TextColumn::make('description')->label('Keterangan')->searchable(),
                TextColumn::make('feeType.name')->label('Jenis Biaya')->placeholder('—')->toggleable(),
                TextColumn::make('amount')->label('Jumlah')->money('IDR'),
                TextColumn::make('paid_amount')->label('Terbayar')->money('IDR'),
                TextColumn::make('remaining_amount')->label('Sisa')->money('IDR'),
                TextColumn::make('status')->label('Status')->badge()->color(fn (string $state): string => $state === 'lunas' ? 'success' : 'warning')
                    ->formatStateUsing(fn (string $state): string => $state === 'lunas' ? 'Lunas' : 'Belum Lunas'),
                TextColumn::make('due_date')->label('Jatuh Tempo')->date('d/m/Y')->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options([
                    'belum_lunas' => 'Belum Lunas',
                    'lunas' => 'Lunas',
                ]),
                SelectFilter::make('academic_year_id')->label('Tahun Ajaran')->relationship('academicYear', 'name'),
                SelectFilter::make('fee_type_id')->label('Jenis Biaya')->relationship('feeType', 'name')->searchable()->preload(),
            ])
            ->headerActions([
                Action::make('buatTagihanMassal')
                    ->label('Buat Tagihan Massal per Rombel')
                    ->icon(Heroicon::OutlinedUsers)
                    ->schema([
                        Select::make('class_group_id')->label('Rombel')->options(fn (): array => ClassGroup::query()->orderBy('name')->pluck('name', 'id')->all())->searchable()->required(),
                        Select::make('fee_type_id')->label('Jenis Biaya')->options(fn (): array => FeeType::query()->orderBy('name')->pluck('name', 'id')->all())->searchable()->required(),
                        DatePicker::make('due_date')->label('Jatuh Tempo')->native(false),
                    ])
                    ->action(function (array $data, StudentBillingService $service) {
                        $classGroup = ClassGroup::query()->findOrFail((int) $data['class_group_id']);
                        $feeType = FeeType::query()->findOrFail((int) $data['fee_type_id']);

                        $result = $service->generateForClassGroup($classGroup, $feeType, $data['due_date'] ?? null);

                        Notification::make()
                            ->title('Tagihan massal selesai')
                            ->body("Dibuat: {$result['dibuat']}, dilewati (sudah ada): {$result['dilewati']}")
                            ->success()
                            ->send();
                    }),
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
        return [
            PaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudentBills::route('/'),
            'create' => CreateStudentBill::route('/create'),
            'edit' => EditStudentBill::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\TeacherAttendances;

use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Filament\Resources\TeacherAttendances\Pages\CreateTeacherAttendance;
use App\Filament\Resources\TeacherAttendances\Pages\EditTeacherAttendance;
use App\Filament\Resources\TeacherAttendances\Pages\ListTeacherAttendances;
use App\Models\TeacherAttendance;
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
use Filament\Forms\Components\TimePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TeacherAttendanceResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = TeacherAttendance::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?string $modelLabel = 'presensi GTK';

    protected static ?string $pluralModelLabel = 'presensi GTK';

    protected static ?string $navigationLabel = 'Presensi GTK';

    protected static string|\UnitEnum|null $navigationGroup = 'Presensi & Jurnal';

    protected static ?int $navigationSort = 3;

    protected static function moduleCode(): string
    {
        return 'M04';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('teacher_id')->label('GTK')->relationship('teacher', 'name')->searchable()->preload()->required()
                    ->rules(function (Get $get, ?TeacherAttendance $record = null): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get, $record) {
                                $date = $get('attendance_date');

                                if (! $value || ! $date) {
                                    return;
                                }

                                $exists = TeacherAttendance::query()
                                    ->where('teacher_id', $value)
                                    ->whereDate('attendance_date', $date)
                                    ->when($record?->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('GTK ini sudah tercatat presensinya pada tanggal tersebut.');
                                }
                            },
                        ];
                    }),
                DatePicker::make('attendance_date')->label('Tanggal')->native(false)->required(),
                Select::make('status')->label('Status')->options([
                    'hadir' => 'Hadir',
                    'izin' => 'Izin',
                    'sakit' => 'Sakit',
                    'alpa' => 'Alpa',
                ])->required()->default('hadir'),
                TimePicker::make('check_in_at')->label('Jam Masuk')->seconds(false),
                TimePicker::make('check_out_at')->label('Jam Pulang')->seconds(false),
                TextInput::make('location_name')->label('Lokasi Presensi')->nullable()->maxLength(255),
                TextInput::make('latitude')->label('Garis Lintang')->numeric()->step(0.0000001)->nullable(),
                TextInput::make('longitude')->label('Garis Bujur')->numeric()->step(0.0000001)->nullable(),
                Textarea::make('notes')->label('Catatan')->rows(3)->nullable()->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('attendance_date')->label('Tanggal')->date('d/m/Y')->sortable(),
                TextColumn::make('teacher.name')->label('GTK')->searchable()->sortable(),
                TextColumn::make('status_label')->label('Status')->badge()->color(fn (string $state): string => match ($state) {
                    'Hadir' => 'success',
                    'Izin' => 'warning',
                    'Sakit' => 'info',
                    default => 'danger',
                }),
                TextColumn::make('check_in_at')->label('Masuk')->placeholder('—'),
                TextColumn::make('check_out_at')->label('Pulang')->placeholder('—'),
                TextColumn::make('location_name')->label('Lokasi')->placeholder('—')->toggleable(),
            ])
            ->defaultSort('attendance_date', 'desc')
            ->filters([
                SelectFilter::make('status')->label('Status')->options([
                    'hadir' => 'Hadir',
                    'izin' => 'Izin',
                    'sakit' => 'Sakit',
                    'alpa' => 'Alpa',
                ]),
                SelectFilter::make('teacher_id')->label('GTK')->relationship('teacher', 'name')->searchable()->preload(),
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
            'index' => ListTeacherAttendances::route('/'),
            'create' => CreateTeacherAttendance::route('/create'),
            'edit' => EditTeacherAttendance::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\AttendanceSettings;

use App\Filament\Resources\AttendanceSettings\Pages\CreateAttendanceSetting;
use App\Filament\Resources\AttendanceSettings\Pages\EditAttendanceSetting;
use App\Filament\Resources\AttendanceSettings\Pages\ListAttendanceSettings;
use App\Filament\Resources\Concerns\GatesModuleAccess;
use App\Models\AttendanceSetting;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AttendanceSettingResource extends Resource
{
    use GatesModuleAccess;

    protected static ?string $model = AttendanceSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $modelLabel = 'pengaturan presensi';

    protected static ?string $pluralModelLabel = 'pengaturan presensi';

    protected static ?string $navigationLabel = 'Pengaturan Presensi';

    protected static string|\UnitEnum|null $navigationGroup = 'Presensi & Jurnal';

    protected static ?int $navigationSort = 1;

    protected static function moduleCode(): string
    {
        return 'M04';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('student_mode')->label('Mode Presensi Siswa')->options([
                    'harian' => 'Per Hari',
                    'per_jam' => 'Per Jam Pelajaran',
                ])->required()->default('harian'),
                Toggle::make('teacher_location_validation_enabled')->label('Validasi Lokasi Presensi GTK')->default(false),
                TextInput::make('teacher_location_radius_meters')->label('Radius Validasi Lokasi (meter)')->numeric()->minValue(1)->nullable(),
                TimePicker::make('check_in_start')->label('Jam Mulai Presensi')->seconds(false),
                TimePicker::make('check_in_end')->label('Jam Akhir Presensi')->seconds(false)
                    ->rules(function (Get $get): array {
                        return [
                            function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                $start = $get('check_in_start');

                                if (blank($value) || blank($start)) {
                                    return;
                                }

                                if (strtotime((string) $value) < strtotime((string) $start)) {
                                    $fail('Jam akhir presensi harus sama dengan atau setelah jam mulai presensi.');
                                }
                            },
                        ];
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('school.name')->label('Sekolah'),
                TextColumn::make('student_mode')->label('Mode Siswa')
                    ->formatStateUsing(fn (string $state): string => $state === 'per_jam' ? 'Per Jam Pelajaran' : 'Per Hari'),
                IconColumn::make('teacher_location_validation_enabled')->label('Validasi Lokasi GTK')->boolean(),
                TextColumn::make('teacher_location_radius_meters')->label('Radius (meter)')->placeholder('—'),
                TextColumn::make('check_in_start')->label('Mulai'),
                TextColumn::make('check_in_end')->label('Akhir'),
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
            'index' => ListAttendanceSettings::route('/'),
            'create' => CreateAttendanceSetting::route('/create'),
            'edit' => EditAttendanceSetting::route('/{record}/edit'),
        ];
    }
}

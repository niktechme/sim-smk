<?php

namespace App\Filament\Resources\Teachers\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->label('Nama GTK')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                TextInput::make('employee_number')
                    ->label('Nomor Pegawai (NIP/NIY)')
                    ->nullable()
                    ->maxLength(100)
                    ->unique(
                        table: 'teachers',
                        column: 'employee_number',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where(
                            'school_id',
                            Filament::getTenant()?->getKey(),
                        ),
                    ),
                Select::make('type')
                    ->label('Jenis GTK')
                    ->options([
                        'guru' => 'Guru',
                        'tendik' => 'Tenaga Kependidikan',
                    ])
                    ->required()
                    ->default('guru'),
                Select::make('user_id')
                    ->label('Akun Login Terkait')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->unique(ignoreRecord: true)
                    ->helperText('Opsional. Kaitkan dengan akun pengguna bila GTK memiliki akses login.'),
                Select::make('expertise_concentration_id')
                    ->label('Konsentrasi Keahlian')
                    ->relationship('expertiseConcentration', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),
                Select::make('gender')
                    ->label('Jenis Kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ])
                    ->nullable(),
                TextInput::make('birth_place')
                    ->label('Tempat Lahir')
                    ->nullable()
                    ->maxLength(255),
                DatePicker::make('birth_date')
                    ->label('Tanggal Lahir')
                    ->native(false)
                    ->nullable(),
                TextInput::make('email')
                    ->label('Surel')
                    ->email()
                    ->nullable()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('Nomor Telepon')
                    ->tel()
                    ->nullable()
                    ->maxLength(255),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
                Textarea::make('address')
                    ->label('Alamat')
                    ->rows(3)
                    ->nullable()
                    ->columnSpanFull(),
            ]);
    }
}

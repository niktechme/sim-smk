<?php

namespace App\Filament\Resources\Students\Schemas;

use App\Models\StudentAttributeDefinition;
use Closure;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Identitas Siswa')
                    ->columns(2)
                    ->columnSpanFull()
                    ->components([
                        TextInput::make('name')
                            ->label('Nama Siswa')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('nis')
                            ->label('NIS')
                            ->nullable()
                            ->maxLength(50)
                            ->unique(
                                table: 'students',
                                column: 'nis',
                                ignoreRecord: true,
                                modifyRuleUsing: fn (Unique $rule): Unique => $rule->where(
                                    'school_id',
                                    Filament::getTenant()?->getKey(),
                                ),
                            ),
                        TextInput::make('nisn')
                            ->label('NISN')
                            ->nullable()
                            ->maxLength(20)
                            ->unique(
                                table: 'students',
                                column: 'nisn',
                                ignoreRecord: true,
                                modifyRuleUsing: fn (Unique $rule): Unique => $rule->where(
                                    'school_id',
                                    Filament::getTenant()?->getKey(),
                                ),
                            ),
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
                    ]),
                Section::make('Atribut Tambahan Siswa')
                    ->columnSpanFull()
                    ->components([
                        Repeater::make('attributeValues')
                            ->relationship()
                            ->defaultItems(0)
                            ->label('Atribut Tambahan')
                            ->schema([
                                Select::make('student_attribute_definition_id')
                                    ->label('Atribut')
                                    ->options(fn (): array => StudentAttributeDefinition::query()
                                        ->orderBy('sort_order')
                                        ->orderBy('name')
                                        ->pluck('name', 'id')
                                        ->all())
                                    ->required()
                                    ->rules(function (Get $get): array {
                                        return [
                                            function (string $attribute, mixed $value, Closure $fail) use ($get) {
                                                if (blank($value)) {
                                                    return;
                                                }

                                                $rows = $get('../');
                                                $count = 0;

                                                foreach ((array) $rows as $row) {
                                                    if (is_array($row) && (string) ($row['student_attribute_definition_id'] ?? '') === (string) $value) {
                                                        $count++;
                                                    }
                                                }

                                                if ($count > 1) {
                                                    $fail('Atribut ini sudah dipilih pada baris lain. Setiap atribut hanya boleh diisi satu kali untuk satu siswa.');
                                                }
                                            },
                                        ];
                                    }),
                                TextInput::make('value')
                                    ->label('Nilai')
                                    ->required()
                                    ->maxLength(255),
                            ])
                            ->columns(2),
                    ]),
            ]);
    }
}

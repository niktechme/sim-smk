<?php

namespace App\Filament\Resources\Semesters\Schemas;

use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rules\Unique;

class SemesterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('academic_year_id')
                    ->label('Tahun Ajaran')
                    ->relationship('academicYear', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->columnSpanFull(),
                TextInput::make('name')
                    ->label('Nama Semester')
                    ->required()
                    ->maxLength(100)
                    ->unique(
                        table: 'semesters',
                        column: 'name',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule->where(
                            'academic_year_id',
                            $get('academic_year_id'),
                        ),
                    ),
                Select::make('sequence')
                    ->label('Urutan Semester')
                    ->options([
                        1 => 'Semester 1 (Ganjil)',
                        2 => 'Semester 2 (Genap)',
                    ])
                    ->required()
                    ->unique(
                        table: 'semesters',
                        column: 'sequence',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule->where(
                            'academic_year_id',
                            $get('academic_year_id'),
                        ),
                    ),
                DatePicker::make('starts_on')
                    ->label('Tanggal Mulai')
                    ->native(false),
                DatePicker::make('ends_on')
                    ->label('Tanggal Selesai')
                    ->native(false)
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
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->helperText('Hanya satu semester aktif dalam satu tahun ajaran.'),
                Toggle::make('is_closed')
                    ->label('Ditutup')
                    ->helperText('Data pada semester yang ditutup bersifat baca-saja.'),
            ]);
    }
}

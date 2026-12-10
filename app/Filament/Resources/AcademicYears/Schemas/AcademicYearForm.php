<?php

namespace App\Filament\Resources\AcademicYears\Schemas;

use Closure;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rules\Unique;

class AcademicYearForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->label('Tahun Ajaran')
                    ->required()
                    ->maxLength(20)
                    ->unique(
                        table: 'academic_years',
                        column: 'name',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where(
                            'school_id',
                            Filament::getTenant()?->getKey(),
                        ),
                    )
                    ->helperText('Contoh format: 2026/2027.')
                    ->columnSpanFull(),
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
                    ->helperText('Hanya satu tahun ajaran aktif untuk setiap sekolah.'),
                Toggle::make('is_closed')
                    ->label('Ditutup')
                    ->helperText('Data pada tahun ajaran yang ditutup bersifat baca-saja.'),
            ]);
    }
}

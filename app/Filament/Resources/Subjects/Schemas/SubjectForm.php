<?php

namespace App\Filament\Resources\Subjects\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('code')
                    ->label('Kode Mata Pelajaran')
                    ->required()
                    ->maxLength(50)
                    ->unique(
                        table: 'subjects',
                        column: 'code',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where(
                            'school_id',
                            Filament::getTenant()?->getKey(),
                        ),
                    ),
                TextInput::make('name')
                    ->label('Nama Mata Pelajaran')
                    ->required()
                    ->maxLength(255),
                Select::make('subject_group')
                    ->label('Kelompok Mata Pelajaran')
                    ->options([
                        'umum' => 'Umum',
                        'kejuruan' => 'Kejuruan',
                    ])
                    ->required()
                    ->live(),
                Select::make('expertise_concentration_id')
                    ->label('Konsentrasi Keahlian')
                    ->relationship('expertiseConcentration', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn (Get $get): bool => $get('subject_group') === 'kejuruan')
                    ->required(fn (Get $get): bool => $get('subject_group') === 'kejuruan'),
                Select::make('grade_level')
                    ->label('Tingkat')
                    ->options([
                        'X' => 'X',
                        'XI' => 'XI',
                        'XII' => 'XII',
                    ])
                    ->nullable(),
                TextInput::make('weekly_hours')
                    ->label('Jam Per Minggu')
                    ->numeric()
                    ->minValue(1)
                    ->nullable(),
            ]);
    }
}

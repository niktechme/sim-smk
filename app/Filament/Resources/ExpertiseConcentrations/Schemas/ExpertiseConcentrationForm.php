<?php

namespace App\Filament\Resources\ExpertiseConcentrations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class ExpertiseConcentrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('expertise_program_id')
                    ->label('Program Keahlian')
                    ->relationship('expertiseProgram', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->columnSpanFull(),
                TextInput::make('code')
                    ->label('Kode Konsentrasi')
                    ->nullable()
                    ->maxLength(50),
                TextInput::make('name')
                    ->label('Nama Konsentrasi Keahlian')
                    ->required()
                    ->maxLength(255)
                    ->unique(
                        table: 'expertise_concentrations',
                        column: 'name',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule->where(
                            'expertise_program_id',
                            $get('expertise_program_id'),
                        ),
                    )
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\ExpertisePrograms\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class ExpertiseProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('field_of_expertise_id')
                    ->label('Bidang Keahlian')
                    ->relationship('fieldOfExpertise', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->columnSpanFull(),
                TextInput::make('code')
                    ->label('Kode Program')
                    ->nullable()
                    ->maxLength(50),
                TextInput::make('name')
                    ->label('Nama Program Keahlian')
                    ->required()
                    ->maxLength(255)
                    ->unique(
                        table: 'expertise_programs',
                        column: 'name',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule->where(
                            'field_of_expertise_id',
                            $get('field_of_expertise_id'),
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

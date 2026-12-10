<?php

namespace App\Filament\Resources\ClassGroups\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Unique;

class ClassGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('academic_year_id')
                    ->label('Tahun Ajaran')
                    ->relationship('academicYear', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('is_closed', false))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live(),
                Select::make('grade_level')
                    ->label('Tingkat')
                    ->options([
                        'X' => 'X',
                        'XI' => 'XI',
                        'XII' => 'XII',
                    ])
                    ->required(),
                TextInput::make('name')
                    ->label('Nama Rombel')
                    ->required()
                    ->maxLength(100)
                    ->unique(
                        table: 'class_groups',
                        column: 'name',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule->where(
                            'academic_year_id',
                            $get('academic_year_id'),
                        ),
                    )
                    ->columnSpanFull(),
                Select::make('expertise_concentration_id')
                    ->label('Konsentrasi Keahlian')
                    ->relationship('expertiseConcentration', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('homeroom_teacher_id')
                    ->label('Wali Kelas')
                    ->relationship('homeroomTeacher', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),
                TextInput::make('capacity')
                    ->label('Kapasitas')
                    ->numeric()
                    ->minValue(1)
                    ->nullable(),
            ]);
    }
}

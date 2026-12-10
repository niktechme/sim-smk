<?php

namespace App\Filament\Resources\StudentAttributeDefinitions\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class StudentAttributeDefinitionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('code')
                    ->label('Kode Atribut')
                    ->required()
                    ->maxLength(100)
                    ->unique(
                        table: 'student_attribute_definitions',
                        column: 'code',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where(
                            'school_id',
                            Filament::getTenant()?->getKey(),
                        ),
                    )
                    ->helperText('Contoh: ukuran_seragam_praktik.'),
                TextInput::make('name')
                    ->label('Nama Atribut')
                    ->required()
                    ->maxLength(255),
                Select::make('type')
                    ->label('Tipe Nilai')
                    ->options([
                        'text' => 'Teks',
                        'number' => 'Angka',
                        'date' => 'Tanggal',
                        'boolean' => 'Ya / Tidak',
                        'select' => 'Pilihan',
                    ])
                    ->required()
                    ->default('text'),
                TextInput::make('sort_order')
                    ->label('Urutan Tampil')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_required')
                    ->label('Wajib Diisi')
                    ->columnSpanFull(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\SchoolModules\Schemas;

use App\SchoolModuleCode;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class SchoolModuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('module')
                    ->label('Modul')
                    ->options(fn (): array => SchoolModuleCode::options())
                    ->required()
                    ->unique(
                        table: 'school_modules',
                        column: 'module',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where(
                            'school_id',
                            Filament::getTenant()?->getKey(),
                        ),
                    ),
                Toggle::make('is_enabled')
                    ->label('Aktif')
                    ->default(false)
                    ->helperText('Nonaktifkan modul yang tidak dilanggan sekolah ini.'),
            ]);
    }
}

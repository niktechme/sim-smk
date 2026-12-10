<?php

namespace App\Filament\Resources\CompetencySchemes\Pages;

use App\Filament\Resources\CompetencySchemes\CompetencySchemeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompetencySchemes extends ListRecords
{
    protected static string $resource = CompetencySchemeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Skema UKK'),
        ];
    }
}

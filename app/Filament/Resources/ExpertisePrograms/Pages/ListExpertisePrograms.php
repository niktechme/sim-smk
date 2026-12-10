<?php

namespace App\Filament\Resources\ExpertisePrograms\Pages;

use App\Filament\Resources\ExpertisePrograms\ExpertiseProgramResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExpertisePrograms extends ListRecords
{
    protected static string $resource = ExpertiseProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Program Keahlian'),
        ];
    }
}

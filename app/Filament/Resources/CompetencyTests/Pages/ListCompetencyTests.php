<?php

namespace App\Filament\Resources\CompetencyTests\Pages;

use App\Filament\Resources\CompetencyTests\CompetencyTestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompetencyTests extends ListRecords
{
    protected static string $resource = CompetencyTestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Jadwal UKK'),
        ];
    }
}

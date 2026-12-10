<?php

namespace App\Filament\Resources\ExpertiseConcentrations\Pages;

use App\Filament\Resources\ExpertiseConcentrations\ExpertiseConcentrationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExpertiseConcentrations extends ListRecords
{
    protected static string $resource = ExpertiseConcentrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Konsentrasi Keahlian'),
        ];
    }
}

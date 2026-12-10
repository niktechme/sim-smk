<?php

namespace App\Filament\Resources\WorkshopTools\Pages;

use App\Filament\Resources\WorkshopTools\WorkshopToolResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWorkshopTools extends ListRecords
{
    protected static string $resource = WorkshopToolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Alat'),
        ];
    }
}

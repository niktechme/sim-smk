<?php

namespace App\Filament\Resources\ProductionAssignments\Pages;

use App\Filament\Resources\ProductionAssignments\ProductionAssignmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProductionAssignments extends ListRecords
{
    protected static string $resource = ProductionAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Penugasan Produksi'),
        ];
    }
}

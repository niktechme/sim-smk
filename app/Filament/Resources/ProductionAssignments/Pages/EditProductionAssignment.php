<?php

namespace App\Filament\Resources\ProductionAssignments\Pages;

use App\Filament\Resources\ProductionAssignments\ProductionAssignmentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProductionAssignment extends EditRecord
{
    protected static string $resource = ProductionAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

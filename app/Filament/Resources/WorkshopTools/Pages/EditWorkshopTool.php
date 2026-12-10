<?php

namespace App\Filament\Resources\WorkshopTools\Pages;

use App\Filament\Resources\WorkshopTools\WorkshopToolResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWorkshopTool extends EditRecord
{
    protected static string $resource = WorkshopToolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

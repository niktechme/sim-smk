<?php

namespace App\Filament\Resources\ConsumableMaterials\Pages;

use App\Filament\Resources\ConsumableMaterials\ConsumableMaterialResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditConsumableMaterial extends EditRecord
{
    protected static string $resource = ConsumableMaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

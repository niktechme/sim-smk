<?php

namespace App\Filament\Resources\ConsumableUsages\Pages;

use App\Filament\Resources\ConsumableUsages\ConsumableUsageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditConsumableUsage extends EditRecord
{
    protected static string $resource = ConsumableUsageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\ConsumableUsages\Pages;

use App\Filament\Resources\ConsumableUsages\ConsumableUsageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListConsumableUsages extends ListRecords
{
    protected static string $resource = ConsumableUsageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Pemakaian Bahan'),
        ];
    }
}

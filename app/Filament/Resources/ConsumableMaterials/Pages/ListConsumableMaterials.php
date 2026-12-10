<?php

namespace App\Filament\Resources\ConsumableMaterials\Pages;

use App\Filament\Resources\ConsumableMaterials\ConsumableMaterialResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListConsumableMaterials extends ListRecords
{
    protected static string $resource = ConsumableMaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Bahan Habis Pakai'),
        ];
    }
}

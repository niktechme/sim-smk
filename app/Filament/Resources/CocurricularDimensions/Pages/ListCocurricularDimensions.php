<?php

namespace App\Filament\Resources\CocurricularDimensions\Pages;

use App\Filament\Resources\CocurricularDimensions\CocurricularDimensionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCocurricularDimensions extends ListRecords
{
    protected static string $resource = CocurricularDimensionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Dimensi Kokurikuler'),
        ];
    }
}

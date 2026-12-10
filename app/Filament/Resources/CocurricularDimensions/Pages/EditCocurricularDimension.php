<?php

namespace App\Filament\Resources\CocurricularDimensions\Pages;

use App\Filament\Resources\CocurricularDimensions\CocurricularDimensionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCocurricularDimension extends EditRecord
{
    protected static string $resource = CocurricularDimensionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

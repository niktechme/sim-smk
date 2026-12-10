<?php

namespace App\Filament\Resources\FieldOfExpertises\Pages;

use App\Filament\Resources\FieldOfExpertises\FieldOfExpertiseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFieldOfExpertise extends EditRecord
{
    protected static string $resource = FieldOfExpertiseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

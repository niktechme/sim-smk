<?php

namespace App\Filament\Resources\StudentAttributeDefinitions\Pages;

use App\Filament\Resources\StudentAttributeDefinitions\StudentAttributeDefinitionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentAttributeDefinition extends EditRecord
{
    protected static string $resource = StudentAttributeDefinitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\ExpertisePrograms\Pages;

use App\Filament\Resources\ExpertisePrograms\ExpertiseProgramResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditExpertiseProgram extends EditRecord
{
    protected static string $resource = ExpertiseProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

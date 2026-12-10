<?php

namespace App\Filament\Resources\ExpertiseConcentrations\Pages;

use App\Filament\Resources\ExpertiseConcentrations\ExpertiseConcentrationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditExpertiseConcentration extends EditRecord
{
    protected static string $resource = ExpertiseConcentrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\CompetencyTests\Pages;

use App\Filament\Resources\CompetencyTests\CompetencyTestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCompetencyTest extends EditRecord
{
    protected static string $resource = CompetencyTestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

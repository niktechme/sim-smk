<?php

namespace App\Filament\Resources\CompetencySchemes\Pages;

use App\Filament\Resources\CompetencySchemes\CompetencySchemeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCompetencyScheme extends EditRecord
{
    protected static string $resource = CompetencySchemeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

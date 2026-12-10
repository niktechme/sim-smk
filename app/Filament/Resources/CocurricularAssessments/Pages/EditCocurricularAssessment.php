<?php

namespace App\Filament\Resources\CocurricularAssessments\Pages;

use App\Filament\Resources\CocurricularAssessments\CocurricularAssessmentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCocurricularAssessment extends EditRecord
{
    protected static string $resource = CocurricularAssessmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

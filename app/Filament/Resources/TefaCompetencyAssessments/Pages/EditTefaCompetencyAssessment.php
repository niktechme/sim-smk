<?php

namespace App\Filament\Resources\TefaCompetencyAssessments\Pages;

use App\Filament\Resources\TefaCompetencyAssessments\TefaCompetencyAssessmentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTefaCompetencyAssessment extends EditRecord
{
    protected static string $resource = TefaCompetencyAssessmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

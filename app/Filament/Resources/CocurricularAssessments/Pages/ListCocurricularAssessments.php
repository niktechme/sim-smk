<?php

namespace App\Filament\Resources\CocurricularAssessments\Pages;

use App\Filament\Resources\CocurricularAssessments\CocurricularAssessmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCocurricularAssessments extends ListRecords
{
    protected static string $resource = CocurricularAssessmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Penilaian Kokurikuler'),
        ];
    }
}

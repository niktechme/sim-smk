<?php

namespace App\Filament\Resources\TefaCompetencyAssessments\Pages;

use App\Filament\Resources\TefaCompetencyAssessments\TefaCompetencyAssessmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTefaCompetencyAssessments extends ListRecords
{
    protected static string $resource = TefaCompetencyAssessmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Penilaian Kompetensi TEFA'),
        ];
    }
}

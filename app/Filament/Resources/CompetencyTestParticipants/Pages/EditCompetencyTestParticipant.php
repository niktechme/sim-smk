<?php

namespace App\Filament\Resources\CompetencyTestParticipants\Pages;

use App\Filament\Resources\CompetencyTestParticipants\CompetencyTestParticipantResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCompetencyTestParticipant extends EditRecord
{
    protected static string $resource = CompetencyTestParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

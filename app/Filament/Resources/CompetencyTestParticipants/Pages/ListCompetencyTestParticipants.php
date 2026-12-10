<?php

namespace App\Filament\Resources\CompetencyTestParticipants\Pages;

use App\Filament\Resources\CompetencyTestParticipants\CompetencyTestParticipantResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompetencyTestParticipants extends ListRecords
{
    protected static string $resource = CompetencyTestParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Peserta UKK'),
        ];
    }
}

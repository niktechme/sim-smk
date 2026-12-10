<?php

namespace App\Filament\Resources\Assessors\Pages;

use App\Filament\Resources\Assessors\AssessorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAssessors extends ListRecords
{
    protected static string $resource = AssessorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Asesor'),
        ];
    }
}

<?php

namespace App\Filament\Resources\FieldOfExpertises\Pages;

use App\Filament\Resources\FieldOfExpertises\FieldOfExpertiseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFieldOfExpertises extends ListRecords
{
    protected static string $resource = FieldOfExpertiseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Bidang Keahlian'),
        ];
    }
}

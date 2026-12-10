<?php

namespace App\Filament\Resources\GraduateTracers\Pages;

use App\Filament\Resources\GraduateTracers\GraduateTracerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGraduateTracers extends ListRecords
{
    protected static string $resource = GraduateTracerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Penelusuran Tamatan'),
        ];
    }
}

<?php

namespace App\Filament\Resources\SchoolModules\Pages;

use App\Filament\Resources\SchoolModules\SchoolModuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSchoolModules extends ListRecords
{
    protected static string $resource = SchoolModuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Modul'),
        ];
    }
}

<?php

namespace App\Filament\Resources\StudentAttributeDefinitions\Pages;

use App\Filament\Resources\StudentAttributeDefinitions\StudentAttributeDefinitionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentAttributeDefinitions extends ListRecords
{
    protected static string $resource = StudentAttributeDefinitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Atribut Siswa'),
        ];
    }
}

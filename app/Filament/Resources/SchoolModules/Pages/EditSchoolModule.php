<?php

namespace App\Filament\Resources\SchoolModules\Pages;

use App\Filament\Resources\SchoolModules\SchoolModuleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSchoolModule extends EditRecord
{
    protected static string $resource = SchoolModuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

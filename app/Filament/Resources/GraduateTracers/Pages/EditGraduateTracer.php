<?php

namespace App\Filament\Resources\GraduateTracers\Pages;

use App\Filament\Resources\GraduateTracers\GraduateTracerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGraduateTracer extends EditRecord
{
    protected static string $resource = GraduateTracerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

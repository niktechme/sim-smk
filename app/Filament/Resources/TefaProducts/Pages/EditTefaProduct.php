<?php

namespace App\Filament\Resources\TefaProducts\Pages;

use App\Filament\Resources\TefaProducts\TefaProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTefaProduct extends EditRecord
{
    protected static string $resource = TefaProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

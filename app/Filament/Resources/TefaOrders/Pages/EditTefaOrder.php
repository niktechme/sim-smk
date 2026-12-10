<?php

namespace App\Filament\Resources\TefaOrders\Pages;

use App\Filament\Resources\TefaOrders\TefaOrderResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTefaOrder extends EditRecord
{
    protected static string $resource = TefaOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

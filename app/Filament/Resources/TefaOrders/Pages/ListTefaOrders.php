<?php

namespace App\Filament\Resources\TefaOrders\Pages;

use App\Filament\Resources\TefaOrders\TefaOrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTefaOrders extends ListRecords
{
    protected static string $resource = TefaOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Pesanan TEFA'),
        ];
    }
}

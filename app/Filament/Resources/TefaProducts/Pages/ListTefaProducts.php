<?php

namespace App\Filament\Resources\TefaProducts\Pages;

use App\Filament\Resources\TefaProducts\TefaProductResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTefaProducts extends ListRecords
{
    protected static string $resource = TefaProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Produk/Jasa TEFA'),
        ];
    }
}

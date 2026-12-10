<?php

namespace App\Filament\Resources\ToolLoans\Pages;

use App\Filament\Resources\ToolLoans\ToolLoanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListToolLoans extends ListRecords
{
    protected static string $resource = ToolLoanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Peminjaman Alat'),
        ];
    }
}

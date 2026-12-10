<?php

namespace App\Filament\Resources\ToolLoans\Pages;

use App\Filament\Resources\ToolLoans\ToolLoanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditToolLoan extends EditRecord
{
    protected static string $resource = ToolLoanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

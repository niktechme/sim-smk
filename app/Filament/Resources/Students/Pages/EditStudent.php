<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Students\StudentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditStudent extends EditRecord
{
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('Hapus'),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $seenDefinitionIds = [];
        $errors = [];

        foreach ((array) ($data['attributeValues'] ?? []) as $key => $row) {
            if (! is_array($row) || blank($row['student_attribute_definition_id'] ?? null)) {
                continue;
            }

            $definitionId = (string) $row['student_attribute_definition_id'];

            if (in_array($definitionId, $seenDefinitionIds, true)) {
                $errors["data.attributeValues.{$key}.student_attribute_definition_id"] = 'Atribut ini sudah dipilih pada baris lain. Setiap atribut hanya boleh diisi satu kali untuk satu siswa.';
            }

            $seenDefinitionIds[] = $definitionId;
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $data;
    }
}

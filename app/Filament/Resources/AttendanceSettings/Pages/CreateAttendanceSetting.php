<?php

namespace App\Filament\Resources\AttendanceSettings\Pages;

use App\Filament\Resources\AttendanceSettings\AttendanceSettingResource;
use App\Models\AttendanceSetting;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateAttendanceSetting extends CreateRecord
{
    protected static string $resource = AttendanceSettingResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $tenant = Filament::getTenant();

        $exists = AttendanceSetting::query()
            ->when($tenant !== null, fn ($query) => $query->where('school_id', $tenant->getKey()))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'data.student_mode' => 'Pengaturan presensi untuk sekolah ini sudah ada. Ubah pengaturan yang sudah ada.',
            ]);
        }

        return $data;
    }
}

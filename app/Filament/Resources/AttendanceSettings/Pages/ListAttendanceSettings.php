<?php

namespace App\Filament\Resources\AttendanceSettings\Pages;

use App\Filament\Resources\AttendanceSettings\AttendanceSettingResource;
use App\Models\AttendanceSetting;
use Filament\Actions\CreateAction;
use Filament\Facades\Filament;
use Filament\Resources\Pages\ListRecords;

class ListAttendanceSettings extends ListRecords
{
    protected static string $resource = AttendanceSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Pengaturan Presensi')
                ->visible(fn (): bool => ! $this->attendanceSettingExists()),
        ];
    }

    protected function attendanceSettingExists(): bool
    {
        $tenant = Filament::getTenant();

        return AttendanceSetting::query()
            ->when($tenant !== null, fn ($query) => $query->where('school_id', $tenant->getKey()))
            ->exists();
    }
}

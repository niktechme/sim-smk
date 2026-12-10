<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\SchoolModule;
use App\SchoolModuleCode;
use Illuminate\Database\Seeder;

class SchoolModuleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (School::query()->get() as $school) {
            foreach (SchoolModuleCode::cases() as $code) {
                SchoolModule::firstOrCreate(
                    [
                        'school_id' => $school->id,
                        'module' => $code->value,
                    ],
                    [
                        'is_enabled' => $code->isActiveByDefault(),
                    ],
                );
            }
        }
    }
}

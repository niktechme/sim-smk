<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\School;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        $organization = Organization::query()->where('code', 'YAY-CONTOH-001')->firstOrFail();

        $schools = [
            [
                'name' => 'SMK Contoh Nusantara 1',
                'npsn' => '12345678',
                'address' => 'Jalan Pendidikan Raya Nomor 1, Jakarta',
                'phone' => '(021) 555-0102',
                'email' => 'smk1@contoh.id',
            ],
            [
                'name' => 'SMK Contoh Nusantara 2',
                'npsn' => '87654321',
                'address' => 'Jalan Teknika Nomor 2, Bandung',
                'phone' => '(022) 555-0103',
                'email' => 'smk2@contoh.id',
            ],
        ];

        foreach ($schools as $school) {
            School::updateOrCreate(
                ['npsn' => $school['npsn']],
                [
                    'organization_id' => $organization->id,
                    'name' => $school['name'],
                    'address' => $school['address'],
                    'phone' => $school['phone'],
                    'email' => $school['email'],
                    'logo_path' => null,
                    'kop_surat' => $school['name']."\n{$school['address']}\nTelepon: {$school['phone']} | Surel: {$school['email']}",
                    'is_active' => true,
                ],
            );
        }
    }
}

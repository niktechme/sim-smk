<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        Organization::updateOrCreate(
            ['code' => 'YAY-CONTOH-001'],
            [
                'name' => 'Yayasan Pendidikan Contoh Nusantara',
                'address' => 'Jalan Pendidikan Raya Nomor 1, Jakarta',
                'phone' => '(021) 555-0101',
                'email' => 'yayasan@contoh.id',
                'is_active' => true,
            ],
        );
    }
}

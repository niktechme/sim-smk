<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->call(RolePermissionSeeder::class);

            return;
        }

        $this->call(RolePermissionSeeder::class);
        $this->call(OrganizationSeeder::class);
        $this->call(SchoolSeeder::class);
        $this->call(SchoolModuleSeeder::class);
        $this->call(MasterAkademikSeeder::class);

        $schoolA = School::query()->where('npsn', '12345678')->firstOrFail();
        $schoolB = School::query()->where('npsn', '87654321')->firstOrFail();

        $superAdmin = $this->userContoh([
            'name' => 'Super Admin Platform',
            'username' => 'superadmin',
            'email' => 'superadmin@sim-smk.local',
        ]);
        $superAdmin->syncSchoolRole($schoolA, 'Super Admin Platform');
        $superAdmin->syncSchoolRole($schoolB, 'Super Admin Platform');

        $adminYayasan = $this->userContoh([
            'name' => 'Admin Yayasan Contoh',
            'username' => 'admin-yayasan',
            'email' => 'admin.yayasan@contoh.id',
        ]);
        $adminYayasan->syncSchoolRole($schoolA, 'Admin Yayasan');
        $adminYayasan->syncSchoolRole($schoolB, 'Admin Yayasan');

        $operatorA = $this->userContoh([
            'name' => 'Operator SMK Contoh 1',
            'username' => 'operator-smk1',
            'email' => 'operator.smk1@contoh.id',
        ]);
        $operatorA->syncSchoolRole($schoolA, 'Operator Sekolah');

        $operatorB = $this->userContoh([
            'name' => 'Operator SMK Contoh 2',
            'username' => 'operator-smk2',
            'email' => 'operator.smk2@contoh.id',
        ]);
        $operatorB->syncSchoolRole($schoolB, 'Operator Sekolah');

        $kepalaA = $this->userContoh([
            'name' => 'Kepala SMK Contoh 1',
            'username' => 'kepala-smk1',
            'email' => 'kepala.smk1@contoh.id',
        ]);
        $kepalaA->syncSchoolRole($schoolA, 'Kepala Sekolah');

        $multiSekolah = $this->userContoh([
            'name' => 'Pengguna Multi Sekolah',
            'username' => 'multi-sekolah',
            'email' => 'multi.sekolah@contoh.id',
        ]);
        $multiSekolah->syncSchoolRole($schoolA, 'Guru');
        $multiSekolah->syncSchoolRole($schoolB, 'Wali Kelas');

        $testUser = $this->userContoh([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
        ]);
        $testUser->syncSchoolRole($schoolA, 'Operator Sekolah');

        $this->call(FaseLanjutanSeeder::class);
    }

    /**
     * @param  array{name: string, username: string, email: string}  $attributes
     */
    protected function userContoh(array $attributes): User
    {
        return User::query()->where('email', $attributes['email'])->first()
            ?? User::factory()->create($attributes);
    }
}

<?php

use App\Models\AuditLog;
use App\Models\School;
use App\Models\SchoolModule;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

test('pengguna sekolah A hanya dapat membaca data operasional sekolah A melalui kueri', function () {
    $schoolA = School::factory()->create();
    $schoolB = School::factory()->create();

    $userA = User::factory()->create();
    $userA->syncSchoolRole($schoolA);

    $userB = User::factory()->create();
    $userB->syncSchoolRole($schoolB);

    $this->actingAs($userA);

    expect(SchoolModule::query()->pluck('school_id')->unique()->values()->all())
        ->toBe([$schoolA->id]);

    $this->actingAs($userB);

    expect(SchoolModule::query()->pluck('school_id')->unique()->values()->all())
        ->toBe([$schoolB->id]);
});

test('pengguna tanpa keanggotaan sekolah tidak dapat membaca data operasional melalui kueri', function () {
    School::factory()->create();

    $userWithoutSchool = User::factory()->create();

    $this->actingAs($userWithoutSchool);

    expect(SchoolModule::query()->count())->toBe(0);
});

test('satu pengguna dapat memiliki peran berbeda di sekolah berbeda', function () {
    $this->seed(RolePermissionSeeder::class);

    $schoolA = School::factory()->create();
    $schoolB = School::factory()->create();

    $user = User::factory()->create();
    $user->syncSchoolRole($schoolA, 'Guru');
    $user->syncSchoolRole($schoolB, 'Wali Kelas');

    expect($user->roleNameForSchool($schoolA))->toBe('Guru')
        ->and($user->roleNameForSchool($schoolB))->toBe('Wali Kelas')
        ->and($user->hasRoleInSchool($schoolA, 'Guru'))->toBeTrue()
        ->and($user->hasRoleInSchool($schoolA, 'Wali Kelas'))->toBeFalse()
        ->and($user->hasRoleInSchool($schoolB, 'Wali Kelas'))->toBeTrue()
        ->and($user->hasRoleInSchool($schoolB, 'Guru'))->toBeFalse();
});

test('sekolah baru mendapatkan feature flag modul dengan M01 aktif secara bawaan', function () {
    $school = School::factory()->create();

    expect($school->schoolModules()->count())->toBe(12)
        ->and($school->hasModuleEnabled('M01'))->toBeTrue()
        ->and($school->hasModuleEnabled('M02'))->toBeFalse();

    $school->schoolModules()->where('module', 'M02')->firstOrFail()->update(['is_enabled' => true]);

    expect($school->hasModuleEnabled('M02'))->toBeTrue()
        ->and($school->enabledModuleCodes()->all())->toBe(['M01', 'M02']);
});

test('perubahan data sekolah tercatat di log audit dengan pengguna waktu dan nilai lama baru', function () {
    $school = School::factory()->create();
    $originalName = $school->name;

    $actor = User::factory()->create();
    $actor->syncSchoolRole($school, null);

    $this->actingAs($actor);

    $school->update(['name' => 'SMK Nama Baru']);

    $log = AuditLog::query()
        ->where('auditable_type', School::class)
        ->where('auditable_id', $school->id)
        ->where('event', 'updated')
        ->latest('id')
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->user_id)->toBe($actor->id)
        ->and($log->school_id)->toBe($school->id)
        ->and($log->created_at)->not->toBeNull()
        ->and($log->old_values['name'])->toBe($originalName)
        ->and($log->new_values['name'])->toBe('SMK Nama Baru');
});

test('log audit tidak mencatat kata sandi pengguna', function () {
    $user = User::factory()->create();

    $log = AuditLog::query()
        ->where('auditable_type', User::class)
        ->where('auditable_id', $user->id)
        ->where('event', 'created')
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->new_values)->not->toHaveKey('password');
});

test('halaman peran dan izin shield dapat dibuka di dalam sekolah', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);

    $this->get("/admin/{$school->getKey()}/shield/roles")
        ->assertOk()
        ->assertSee('Operator Sekolah');
});

test('operator sekolah tidak dapat melihat mengubah atau menghapus super admin', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();

    $superAdmin = User::factory()->create([
        'name' => 'Super Admin Khusus',
        'email' => 'super-admin-khusus@contoh.id',
    ]);
    $superAdmin->syncSchoolRole($school, 'Super Admin Platform');

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $regularUser = User::factory()->create(['name' => 'Pengguna Biasa Sekolah']);
    $regularUser->syncSchoolRole($school, 'Guru');

    setPermissionsTeamId($school->getKey());

    expect($operator->can('update', $superAdmin))->toBeFalse()
        ->and($operator->can('delete', $superAdmin))->toBeFalse()
        ->and($operator->can('update', $regularUser))->toBeTrue();

    $this->actingAs($operator);

    $this->get("/admin/{$school->getKey()}/users")
        ->assertOk()
        ->assertSee('Pengguna Biasa Sekolah')
        ->assertDontSee('super-admin-khusus@contoh.id');

    $this->get("/admin/{$school->getKey()}/users/{$superAdmin->getKey()}/edit")
        ->assertNotFound();
});

test('pengguna tidak dapat mengubah atau menghapus akun sendiri melalui panel pengguna', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $otherUser = User::factory()->create();
    $otherUser->syncSchoolRole($school, 'Guru');

    setPermissionsTeamId($school->getKey());

    expect($operator->can('update', $operator))->toBeFalse()
        ->and($operator->can('delete', $operator))->toBeFalse()
        ->and($operator->can('update', $otherUser))->toBeTrue()
        ->and($operator->can('delete', $otherUser))->toBeTrue();
});

test('pengguna dapat masuk ke aplikasi dengan nama pengguna', function () {
    $user = User::factory()->create(['username' => 'guru.smk1']);

    $response = $this->post(route('login.store'), [
        'email' => 'guru.smk1',
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('dashboard', absolute: false));
});

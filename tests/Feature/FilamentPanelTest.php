<?php

use App\Models\School;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

test('guests are redirected to the filament login page', function () {
    $school = School::factory()->create();

    $this->get(route('filament.admin.pages.dashboard', ['tenant' => $school->getKey()]))
        ->assertRedirect(route('filament.admin.auth.login'));
});

test('filament login page renders for guests', function () {
    $this->get(route('filament.admin.auth.login'))
        ->assertOk();
});

test('authenticated verified users can visit the filament dashboard for their school', function () {
    $school = School::factory()->create();
    $user = User::factory()->create();
    $user->syncSchoolRole($school);

    $this->actingAs($user);

    $this->get(route('filament.admin.pages.dashboard', ['tenant' => $school->getKey()]))
        ->assertOk();
});

test('authenticated unverified users cannot visit the filament dashboard', function () {
    $school = School::factory()->create();
    $user = User::factory()->unverified()->create();
    $user->syncSchoolRole($school);

    $this->actingAs($user);

    $this->get(route('filament.admin.pages.dashboard', ['tenant' => $school->getKey()]))
        ->assertForbidden();
});

test('users cannot visit another school filament dashboard', function () {
    $schoolA = School::factory()->create();
    $schoolB = School::factory()->create();
    $userA = User::factory()->create();
    $userA->syncSchoolRole($schoolA);

    $this->actingAs($userA);

    $this->get(route('filament.admin.pages.dashboard', ['tenant' => $schoolB->getKey()]))
        ->assertNotFound();
});

test('school users only see members of their own school in the panel', function () {
    $this->seed(RolePermissionSeeder::class);

    $schoolA = School::factory()->create();
    $schoolB = School::factory()->create();

    $userSchoolA = User::factory()->create(['name' => 'Pengguna Khusus Sekolah A']);
    $userSchoolA->syncSchoolRole($schoolA, 'Operator Sekolah');

    $userSchoolB = User::factory()->create(['name' => 'Pengguna Khusus Sekolah B']);
    $userSchoolB->syncSchoolRole($schoolB, 'Operator Sekolah');

    $this->actingAs($userSchoolA);

    $this->get("/admin/{$schoolA->getKey()}/users")
        ->assertOk()
        ->assertSee('Pengguna Khusus Sekolah A')
        ->assertDontSee('Pengguna Khusus Sekolah B');

    $this->get("/admin/{$schoolB->getKey()}/users")
        ->assertNotFound();
});

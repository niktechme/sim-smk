<?php

use App\Models\Announcement;
use App\Models\JobVacancy;
use App\Models\School;
use Inertia\Testing\AssertableInertia as Assert;

test('beranda publik hanya menampilkan konten yang memang untuk publik', function () {
    $school = School::factory()->create(['name' => 'SMK Publik Satu', 'is_active' => true]);
    School::factory()->create(['name' => 'SMK Publik Nonaktif', 'is_active' => false]);

    Announcement::factory()->create([
        'school_id' => $school->id,
        'title' => 'Pengumuman Publik Terbit',
        'body' => '<p>Isi pengumuman publik.</p>',
        'audience' => 'semua',
        'is_published' => true,
        'published_at' => now(),
    ]);
    Announcement::factory()->create([
        'school_id' => $school->id,
        'title' => 'Pengumuman Khusus Orang Tua',
        'body' => '<p>Isi khusus orang tua.</p>',
        'audience' => 'orang_tua',
        'is_published' => true,
        'published_at' => now(),
    ]);
    Announcement::factory()->create([
        'school_id' => $school->id,
        'title' => 'Pengumuman Draf Belum Terbit',
        'body' => '<p>Isi draf.</p>',
        'audience' => 'semua',
        'is_published' => false,
        'published_at' => null,
    ]);

    JobVacancy::factory()->create([
        'school_id' => $school->id,
        'title' => 'Lowongan Terbuka Publik',
        'is_published' => true,
        'application_deadline' => now()->addWeek()->toDateString(),
    ]);
    JobVacancy::factory()->create([
        'school_id' => $school->id,
        'title' => 'Lowongan Sudah Lewat Batas',
        'is_published' => true,
        'application_deadline' => now()->subDay()->toDateString(),
    ]);
    JobVacancy::factory()->create([
        'school_id' => $school->id,
        'title' => 'Lowongan Belum Diterbitkan',
        'is_published' => false,
        'application_deadline' => now()->addWeek()->toDateString(),
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('SMK Publik Satu')
        ->assertSee('Pengumuman Publik Terbit')
        ->assertSee('Lowongan Terbuka Publik')
        ->assertDontSee('SMK Publik Nonaktif')
        ->assertDontSee('Pengumuman Khusus Orang Tua')
        ->assertDontSee('Pengumuman Draf Belum Terbit')
        ->assertDontSee('Lowongan Sudah Lewat Batas')
        ->assertDontSee('Lowongan Belum Diterbitkan');
});

test('profil sekolah aktif dapat dibuka publik dan sekolah nonaktif tidak ditemukan', function () {
    $school = School::factory()->create(['name' => 'SMK Profil Publik', 'is_active' => true]);
    $inactive = School::factory()->create(['name' => 'SMK Profil Nonaktif', 'is_active' => false]);

    $this->get("/sekolah/{$school->id}")
        ->assertOk()
        ->assertSee('SMK Profil Publik');

    $this->get("/sekolah/{$inactive->id}")
        ->assertNotFound();
});

test('detail pengumuman publik menampilkan isi teks bersih dan menolak pengumuman khusus', function () {
    $school = School::factory()->create(['is_active' => true]);
    $public = Announcement::factory()->create([
        'school_id' => $school->id,
        'title' => 'Detail Pengumuman Publik',
        'body' => '<p>Isi <strong>penting</strong> untuk semua.</p>',
        'audience' => 'semua',
        'is_published' => true,
        'published_at' => now(),
    ]);
    $private = Announcement::factory()->create([
        'school_id' => $school->id,
        'title' => 'Detail Khusus Orang Tua',
        'body' => '<p>Rahasia orang tua.</p>',
        'audience' => 'orang_tua',
        'is_published' => true,
        'published_at' => now(),
    ]);

    $this->get("/pengumuman/{$public->id}")
        ->assertOk()
        ->assertSee('Detail Pengumuman Publik')
        ->assertSee('Isi penting untuk semua.');

    $this->get("/pengumuman/{$private->id}")
        ->assertNotFound();
});

test('detail lowongan hanya untuk lowongan terbit yang belum lewat batas', function () {
    $school = School::factory()->create(['is_active' => true]);
    $open = JobVacancy::factory()->create([
        'school_id' => $school->id,
        'title' => 'Lowongan Detail Terbuka',
        'is_published' => true,
        'application_deadline' => now()->addWeek()->toDateString(),
    ]);
    $expired = JobVacancy::factory()->create([
        'school_id' => $school->id,
        'title' => 'Lowongan Detail Lewat',
        'is_published' => true,
        'application_deadline' => now()->subDay()->toDateString(),
    ]);

    $this->get("/lowongan/{$open->id}")
        ->assertOk()
        ->assertSee('Lowongan Detail Terbuka');

    $this->get("/lowongan/{$expired->id}")
        ->assertNotFound();
});

test('halaman tentang ppdb daftar pengumuman dan daftar lowongan dapat dibuka publik', function () {
    $school = School::factory()->create(['name' => 'SMK Halaman Publik', 'is_active' => true]);
    $organization = $school->organization;

    $this->get('/tentang')
        ->assertOk()
        ->assertSee($organization->name)
        ->assertSee('SMK Halaman Publik');

    $this->get('/ppdb')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/ppdb')
            ->has('schools', 1)
            ->where('schools.0.nama', 'SMK Halaman Publik'));

    $this->get('/pengumuman')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/announcements')
            ->has('announcements'));

    $this->get('/lowongan')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/vacancies')
            ->has('vacancies'));
});

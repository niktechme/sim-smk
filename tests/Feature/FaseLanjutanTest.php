<?php

use App\Filament\Resources\AttendanceSettings\Pages\CreateAttendanceSetting;
use App\Filament\Resources\CompetencyTests\Pages\CreateCompetencyTest;
use App\Filament\Resources\ConsumableUsages\Pages\CreateConsumableUsage;
use App\Filament\Resources\PklJournals\Pages\CreatePklJournal;
use App\Filament\Resources\PklPlacements\Pages\CreatePklPlacement;
use App\Filament\Resources\TeacherAttendances\Pages\CreateTeacherAttendance;
use App\Filament\Resources\ToolLoans\Pages\CreateToolLoan;
use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\AttendanceSetting;
use App\Models\ClassGroup;
use App\Models\CompetencyScheme;
use App\Models\CompetencyTest;
use App\Models\ConsumableMaterial;
use App\Models\ConsumableUsage;
use App\Models\FeeType;
use App\Models\Industry;
use App\Models\Organization;
use App\Models\PklJournal;
use App\Models\PklPlacement;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentBill;
use App\Models\StudentGrade;
use App\Models\StudentGuardian;
use App\Models\StudentPayment;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\TefaOrder;
use App\Models\TefaOrderItem;
use App\Models\TefaProduct;
use App\Models\ToolLoan;
use App\Models\User;
use App\Models\Workshop;
use App\Models\WorkshopTool;
use App\Notifications\PengumumanSekolah;
use App\Services\EraporExportService;
use App\Services\StudentBillingService;
use Database\Seeders\RolePermissionSeeder;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;

test('resource PKL hanya dapat diakses bila modul M03 aktif dan hanya menampilkan data sekolah sendiri', function () {
    $this->seed(RolePermissionSeeder::class);

    $schoolA = School::factory()->create();
    $schoolB = School::factory()->create();

    Industry::factory()->create(['school_id' => $schoolA->id, 'name' => 'Industri Sekolah A']);
    Industry::factory()->create(['school_id' => $schoolB->id, 'name' => 'Industri Sekolah B']);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($schoolA, 'Operator Sekolah');

    $this->actingAs($operator);

    $this->get("/admin/{$schoolA->getKey()}/industries")
        ->assertForbidden();

    $schoolA->schoolModules()->where('module', 'M03')->update(['is_enabled' => true]);

    $this->get("/admin/{$schoolA->getKey()}/industries")
        ->assertOk()
        ->assertSee('Industri Sekolah A')
        ->assertDontSee('Industri Sekolah B');
});

test('pembimbing industri dapat memvalidasi jurnal PKL lewat tautan token', function () {
    $school = School::factory()->create();
    $placement = PklPlacement::factory()->create(['school_id' => $school->id]);
    $journal = PklJournal::factory()->create([
        'school_id' => $school->id,
        'pkl_placement_id' => $placement->id,
    ]);

    $this->get(route('pkl.journals.validate', $journal->validation_token))
        ->assertOk()
        ->assertSee('Validasi Jurnal PKL');

    $this->post(route('pkl.journals.validate.store', $journal->validation_token), [
        'status' => 'divalidasi',
        'notes' => 'Kegiatan sudah sesuai arahan.',
    ])->assertRedirect(route('pkl.journals.validate', $journal->validation_token));

    expect($journal->fresh()->industry_validation_status)->toBe('divalidasi')
        ->and($journal->fresh()->industry_notes)->toBe('Kegiatan sudah sesuai arahan.');

    $this->get(route('pkl.journals.validate', 'token-tidak-valid'))
        ->assertNotFound();
});

test('pemakaian bahan mengurangi stok dan penghapusan mengembalikannya', function () {
    $school = School::factory()->create();
    $material = ConsumableMaterial::factory()->create([
        'school_id' => $school->id,
        'stock' => '10.00',
    ]);

    $usage = ConsumableUsage::factory()->create([
        'school_id' => $school->id,
        'consumable_material_id' => $material->id,
        'quantity_used' => '2.50',
    ]);

    expect((float) $material->fresh()->stock)->toBe(7.5);

    $usage->delete();

    expect((float) $material->fresh()->stock)->toBe(10.0);
});

test('pemakaian bahan melebihi stok ditolak', function () {
    $school = School::factory()->create();
    $material = ConsumableMaterial::factory()->create([
        'school_id' => $school->id,
        'stock' => '1.00',
    ]);

    expect(fn () => ConsumableUsage::factory()->create([
        'school_id' => $school->id,
        'consumable_material_id' => $material->id,
        'quantity_used' => '5.00',
    ]))->toThrow(ValidationException::class);
});

test('total pesanan TEFA terhitung dari rincian item', function () {
    $school = School::factory()->create();
    $product = TefaProduct::factory()->create([
        'school_id' => $school->id,
        'price' => '100000.00',
    ]);
    $order = TefaOrder::factory()->create(['school_id' => $school->id]);

    TefaOrderItem::factory()->create([
        'school_id' => $school->id,
        'tefa_order_id' => $order->id,
        'tefa_product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => '0.00',
    ]);

    expect((float) $order->fresh()->total_amount)->toBe(200000.0);
});

test('tagihan massal dibuat sekali dan pembayaran melunasi tagihan', function () {
    $school = School::factory()->create();
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $classGroup = ClassGroup::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $academicYear->id,
    ]);

    foreach (range(1, 2) as $index) {
        $student = Student::factory()->create(['school_id' => $school->id]);

        $student->classHistories()->create([
            'school_id' => $school->id,
            'class_group_id' => $classGroup->id,
            'academic_year_id' => $academicYear->id,
        ]);
    }

    $feeType = FeeType::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $academicYear->id,
        'amount' => '100000.00',
    ]);

    $service = app(StudentBillingService::class);

    $first = $service->generateForClassGroup($classGroup, $feeType);
    $second = $service->generateForClassGroup($classGroup, $feeType);

    expect($first)->toBe(['dibuat' => 2, 'dilewati' => 0])
        ->and($second)->toBe(['dibuat' => 0, 'dilewati' => 2]);

    $bill = StudentBill::query()->firstOrFail();
    $payment = StudentPayment::factory()->create([
        'school_id' => $school->id,
        'student_bill_id' => $bill->id,
        'amount' => '100000.00',
    ]);

    expect($bill->fresh()->status)->toBe('lunas')
        ->and((float) $bill->fresh()->paid_amount)->toBe(100000.0);

    $payment->delete();

    expect($bill->fresh()->status)->toBe('belum_lunas')
        ->and((float) $bill->fresh()->paid_amount)->toBe(0.0);
});

test('portal orang tua hanya menampilkan data anak sendiri', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $child = Student::factory()->create(['school_id' => $school->id, 'name' => 'Anak Sendiri']);
    $otherChild = Student::factory()->create(['school_id' => $school->id, 'name' => 'Anak Orang Lain']);

    $parent = User::factory()->create();
    $parent->syncSchoolRole($school, 'Orang Tua');

    StudentGuardian::factory()->create([
        'school_id' => $school->id,
        'student_id' => $child->id,
        'user_id' => $parent->id,
    ]);

    StudentGrade::factory()->create([
        'school_id' => $school->id,
        'student_id' => $child->id,
        'subject_id' => Subject::factory()->create(['school_id' => $school->id])->id,
        'academic_year_id' => AcademicYear::factory()->create(['school_id' => $school->id])->id,
        'score' => '91.00',
    ]);

    $this->actingAs($parent);

    $this->get(route('portal-orang-tua'))
        ->assertOk()
        ->assertInertia(fn (Assert $page): Assert => $page
            ->component('portal-orang-tua')
            ->has('children', 1)
            ->where('children.0.nama', 'Anak Sendiri')
            ->where('children.0.nilai.0.nilai', 91),
        );

    expect($otherChild->name)->toBe('Anak Orang Lain');
});

test('pengumuman terbit mengirim notifikasi kepada orang tua terkait', function () {
    Notification::fake();

    $school = School::factory()->create();
    $student = Student::factory()->create(['school_id' => $school->id]);
    $parent = User::factory()->create();

    StudentGuardian::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'user_id' => $parent->id,
    ]);

    Announcement::create([
        'school_id' => $school->id,
        'title' => 'Pengumuman Libur',
        'body' => 'Sekolah libur pada hari Jumat.',
        'audience' => 'semua',
        'published_at' => now(),
        'is_published' => true,
    ]);

    Notification::assertSentTo($parent, PengumumanSekolah::class);
});

test('dasbor yayasan menampilkan konsolidasi seluruh sekolah dalam yayasan', function () {
    $this->seed(RolePermissionSeeder::class);

    $adminYayasan = User::factory()->create();

    $organization = Organization::factory()->create();
    $schools = School::factory()->count(2)->create(['organization_id' => $organization->id]);

    foreach ($schools as $index => $school) {
        $school->schoolModules()->where('module', 'M12')->update(['is_enabled' => true]);
        $adminYayasan->syncSchoolRole($school, 'Admin Yayasan');
        Student::factory()->count($index + 1)->create(['school_id' => $school->id]);
        Teacher::factory()->create(['school_id' => $school->id]);
    }

    $this->actingAs($adminYayasan);

    $response = $this->get("/admin/{$schools[0]->getKey()}/dasbor-yayasan")
        ->assertOk();

    foreach ($schools as $school) {
        $response->assertSee($school->name);
    }

    $response->assertSee('Total Siswa');
});

test('ekspor e-rapor menghasilkan baris nilai dan berkas xlsx', function () {
    $school = School::factory()->create();
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $student = Student::factory()->create([
        'school_id' => $school->id,
        'nisn' => '0012026001',
    ]);
    $subject = Subject::factory()->create([
        'school_id' => $school->id,
        'code' => 'MAT-X',
    ]);

    StudentGrade::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'subject_id' => $subject->id,
        'academic_year_id' => $academicYear->id,
        'score' => '88.00',
    ]);

    $service = app(EraporExportService::class);
    $rows = $service->collectRows($academicYear);

    expect($rows)->toHaveCount(1)
        ->and($rows->first()['nilai'])->toBe(88.0);

    $path = tempnam(sys_get_temp_dir(), 'erapor-').'.xlsx';
    $service->writeXlsx($rows, $path);

    try {
        expect(file_exists($path))->toBeTrue()
            ->and(filesize($path))->toBeGreaterThan(0);
    } finally {
        @unlink($path);
    }
});

test('kuitansi hanya dapat dibuka anggota sekolah atau wali siswa terkait', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $otherSchool = School::factory()->create();
    $student = Student::factory()->create(['school_id' => $school->id]);
    $bill = StudentBill::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'amount' => '100000.00',
    ]);
    $payment = StudentPayment::factory()->create([
        'school_id' => $school->id,
        'student_bill_id' => $bill->id,
        'amount' => '100000.00',
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);

    $this->get(route('keuangan.kuitansi', $payment->id))
        ->assertOk()
        ->assertSee('Kuitansi Pembayaran')
        ->assertSee($student->name);

    $otherUser = User::factory()->create();
    $otherUser->syncSchoolRole($otherSchool, 'Operator Sekolah');

    $this->actingAs($otherUser);

    $this->get(route('keuangan.kuitansi', $payment->id))
        ->assertForbidden();
});

test('form presensi GTK menolak pencatatan ganda pada tanggal yang sama', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M04')->update(['is_enabled' => true]);
    $teacher = Teacher::factory()->create(['school_id' => $school->id]);
    TeacherAttendance::factory()->create([
        'school_id' => $school->id,
        'teacher_id' => $teacher->id,
        'attendance_date' => '2026-12-10',
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateTeacherAttendance::class)
        ->fillForm([
            'teacher_id' => $teacher->id,
            'attendance_date' => '2026-12-10',
            'status' => 'hadir',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'teacher_id' => 'GTK ini sudah tercatat presensinya pada tanggal tersebut.',
        ]);

    expect(TeacherAttendance::query()->count())->toBe(1);
});

test('form jurnal PKL menolak jurnal ganda pada tanggal yang sama', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M03')->update(['is_enabled' => true]);
    $placement = PklPlacement::factory()->create([
        'school_id' => $school->id,
        'student_id' => Student::factory()->create(['school_id' => $school->id]),
        'industry_id' => Industry::factory()->create(['school_id' => $school->id]),
        'academic_year_id' => AcademicYear::factory()->create(['school_id' => $school->id]),
    ]);
    PklJournal::factory()->create([
        'school_id' => $school->id,
        'pkl_placement_id' => $placement->id,
        'journal_date' => '2026-12-10',
        'activities' => 'Jurnal pertama',
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreatePklJournal::class)
        ->fillForm([
            'pkl_placement_id' => $placement->id,
            'journal_date' => '2026-12-10',
            'activities' => 'Jurnal duplikat',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'pkl_placement_id' => 'Penempatan PKL ini sudah memiliki jurnal pada tanggal tersebut.',
        ]);

    expect(PklJournal::query()->count())->toBe(1);
});

test('form pemakaian bahan menolak jumlah melebihi stok dengan pesan di field jumlah', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M08')->update(['is_enabled' => true]);
    $material = ConsumableMaterial::factory()->create([
        'school_id' => $school->id,
        'workshop_id' => Workshop::factory()->create(['school_id' => $school->id]),
        'stock' => '1.00',
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateConsumableUsage::class)
        ->fillForm([
            'consumable_material_id' => $material->id,
            'quantity_used' => '5',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'quantity_used' => 'Jumlah pemakaian melebihi stok yang tersedia (tersisa 1).',
        ]);

    expect(ConsumableUsage::query()->count())->toBe(0)
        ->and((float) $material->fresh()->stock)->toBe(1.0);
});

test('halaman buat pengaturan presensi menolak pengaturan kedua untuk sekolah yang sama', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M04')->update(['is_enabled' => true]);
    AttendanceSetting::factory()->create(['school_id' => $school->id]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateAttendanceSetting::class)
        ->fillForm(['student_mode' => 'per_jam'])
        ->call('create')
        ->assertHasFormErrors([
            'student_mode' => 'Pengaturan presensi untuk sekolah ini sudah ada. Ubah pengaturan yang sudah ada.',
        ]);

    expect(AttendanceSetting::query()->count())->toBe(1);
});

test('halaman publik menolak perubahan validasi jurnal yang sudah diputuskan', function () {
    $school = School::factory()->create();
    $placement = PklPlacement::factory()->create(['school_id' => $school->id]);
    $journal = PklJournal::factory()->create([
        'school_id' => $school->id,
        'pkl_placement_id' => $placement->id,
        'industry_validation_status' => 'divalidasi',
        'industry_notes' => 'Sudah dicek pembimbing.',
    ]);

    $this->post(route('pkl.journals.validate.store', $journal->validation_token), [
        'status' => 'ditolak',
        'notes' => 'Coba diubah dari tautan publik.',
    ])->assertForbidden();

    expect($journal->fresh()->industry_validation_status)->toBe('divalidasi')
        ->and($journal->fresh()->industry_notes)->toBe('Sudah dicek pembimbing.');
});

test('form penempatan PKL menolak siswa yang bentrok pada rentang tanggal yang sama', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M03')->update(['is_enabled' => true]);
    $student = Student::factory()->create(['school_id' => $school->id]);
    $industry = Industry::factory()->create(['school_id' => $school->id]);
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    PklPlacement::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'industry_id' => $industry->id,
        'academic_year_id' => $academicYear->id,
        'starts_on' => '2026-07-01',
        'ends_on' => '2026-09-30',
        'status' => 'berlangsung',
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreatePklPlacement::class)
        ->fillForm([
            'student_id' => $student->id,
            'industry_id' => $industry->id,
            'academic_year_id' => $academicYear->id,
            'starts_on' => '2026-08-15',
            'ends_on' => '2026-10-15',
            'status' => 'persiapan',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'student_id' => 'Siswa ini sudah memiliki penempatan PKL lain yang bentrok pada rentang tanggal tersebut.',
        ]);

    expect(PklPlacement::query()->count())->toBe(1);
});

test('form jadwal UKK menolak lokasi yang bentrok pada rentang tanggal yang sama', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M07')->update(['is_enabled' => true]);
    $scheme = CompetencyScheme::factory()->create(['school_id' => $school->id]);
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    CompetencyTest::factory()->create([
        'school_id' => $school->id,
        'competency_scheme_id' => $scheme->id,
        'academic_year_id' => $academicYear->id,
        'starts_on' => '2026-12-10',
        'ends_on' => '2026-12-12',
        'location' => 'Lab Komputer 1',
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateCompetencyTest::class)
        ->fillForm([
            'competency_scheme_id' => $scheme->id,
            'academic_year_id' => $academicYear->id,
            'starts_on' => '2026-12-11',
            'ends_on' => '2026-12-13',
            'location' => 'lab komputer 1',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'location' => 'Lokasi ini sudah digunakan jadwal uji kompetensi lain pada rentang tanggal tersebut.',
        ]);

    expect(CompetencyTest::query()->count())->toBe(1);
});

test('form peminjaman alat menolak alat yang sedang terpinjam semua', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M08')->update(['is_enabled' => true]);
    $workshop = Workshop::factory()->create(['school_id' => $school->id]);
    $tool = WorkshopTool::factory()->create([
        'school_id' => $school->id,
        'workshop_id' => $workshop->id,
        'quantity' => 1,
    ]);
    $student = Student::factory()->create(['school_id' => $school->id]);
    ToolLoan::factory()->create([
        'school_id' => $school->id,
        'workshop_tool_id' => $tool->id,
        'student_id' => $student->id,
        'borrowed_at' => '2026-12-01 08:00:00',
        'due_at' => '2026-12-20 08:00:00',
        'returned_at' => null,
        'status' => 'dipinjam',
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateToolLoan::class)
        ->fillForm([
            'workshop_tool_id' => $tool->id,
            'borrower_type' => 'siswa',
            'student_id' => $student->id,
            'borrowed_at' => '2026-12-10 08:00:00',
            'due_at' => '2026-12-15 08:00:00',
            'status' => 'dipinjam',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'workshop_tool_id' => 'Alat ini sedang dipinjam semua pada periode tersebut (terpinjam 1 dari 1).',
        ]);

    expect(ToolLoan::query()->count())->toBe(1);
});

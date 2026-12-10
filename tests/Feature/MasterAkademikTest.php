<?php

use App\Filament\Resources\AcademicYears\Pages\CreateAcademicYear;
use App\Filament\Resources\LessonSchedules\Pages\CreateLessonSchedule;
use App\Filament\Resources\Semesters\Pages\CreateSemester;
use App\Filament\Resources\Students\Pages\EditStudent;
use App\Filament\Resources\Students\RelationManagers\ClassHistoriesRelationManager;
use App\Filament\Resources\Students\RelationManagers\GuardiansRelationManager;
use App\Filament\Resources\Teachers\Pages\CreateTeacher;
use App\Filament\Resources\TeachingJournals\Pages\CreateTeachingJournal;
use App\Models\AcademicYear;
use App\Models\ClassGroup;
use App\Models\ExpertiseConcentration;
use App\Models\ExpertiseProgram;
use App\Models\FieldOfExpertise;
use App\Models\LessonSchedule;
use App\Models\School;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentAttributeDefinition;
use App\Models\StudentAttributeValue;
use App\Models\StudentClassHistory;
use App\Models\StudentGuardian;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeachingJournal;
use App\Models\User;
use App\Services\DapodikImportService;
use Database\Seeders\RolePermissionSeeder;
use Filament\Actions\CreateAction;
use Filament\Facades\Filament;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

test('hierarki bidang program dan konsentrasi terhubung ke rombel', function () {
    $school = School::factory()->create();
    $field = FieldOfExpertise::factory()->create(['school_id' => $school->id]);
    $program = ExpertiseProgram::factory()->create([
        'school_id' => $school->id,
        'field_of_expertise_id' => $field->id,
    ]);
    $concentration = ExpertiseConcentration::factory()->create([
        'school_id' => $school->id,
        'expertise_program_id' => $program->id,
    ]);
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $teacher = Teacher::factory()->create(['school_id' => $school->id]);
    $classGroup = ClassGroup::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $academicYear->id,
        'expertise_concentration_id' => $concentration->id,
        'homeroom_teacher_id' => $teacher->id,
    ]);

    expect($field->expertisePrograms()->whereKey($program->id)->exists())->toBeTrue()
        ->and($program->expertiseConcentrations()->whereKey($concentration->id)->exists())->toBeTrue()
        ->and($concentration->classGroups()->whereKey($classGroup->id)->exists())->toBeTrue()
        ->and($classGroup->homeroomTeacher->is($teacher))->toBeTrue()
        ->and($classGroup->academicYear->is($academicYear))->toBeTrue();
});

test('hanya satu tahun ajaran dan semester aktif untuk setiap sekolah', function () {
    $school = School::factory()->create();

    $yearA = AcademicYear::factory()->create(['school_id' => $school->id, 'is_active' => true]);
    $yearB = AcademicYear::factory()->create(['school_id' => $school->id, 'is_active' => true]);

    $semesterA = Semester::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $yearB->id,
        'name' => 'Semester Ganjil',
        'sequence' => 1,
        'is_active' => true,
    ]);
    $semesterB = Semester::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $yearB->id,
        'name' => 'Semester Genap',
        'sequence' => 2,
        'is_active' => true,
    ]);

    expect($yearA->fresh()->is_active)->toBeFalse()
        ->and($yearB->fresh()->is_active)->toBeTrue()
        ->and($semesterA->fresh()->is_active)->toBeFalse()
        ->and($semesterB->fresh()->is_active)->toBeTrue();
});

test('riwayat rombel tidak tertimpa antar tahun ajaran', function () {
    $school = School::factory()->create();
    $student = Student::factory()->create(['school_id' => $school->id]);

    $yearA = AcademicYear::factory()->create(['school_id' => $school->id, 'name' => '2025/2026']);
    $yearB = AcademicYear::factory()->create(['school_id' => $school->id, 'name' => '2026/2027']);

    $classA = ClassGroup::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $yearA->id,
        'name' => 'X RPL 1',
    ]);
    $classB = ClassGroup::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $yearB->id,
        'name' => 'XI RPL 1',
    ]);

    StudentClassHistory::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'class_group_id' => $classA->id,
        'academic_year_id' => $yearA->id,
    ]);
    StudentClassHistory::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'class_group_id' => $classB->id,
        'academic_year_id' => $yearB->id,
    ]);

    expect($student->classHistories()->count())->toBe(2)
        ->and($student->classGroups()->whereKey($classA->id)->exists())->toBeTrue()
        ->and($student->classGroups()->whereKey($classB->id)->exists())->toBeTrue();

    expect(fn () => StudentClassHistory::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'class_group_id' => $classA->id,
        'academic_year_id' => $yearA->id,
    ]))->toThrow(QueryException::class);
});

test('pengguna sekolah A hanya membaca data master akademik sekolah A melalui kueri', function () {
    $schoolA = School::factory()->create();
    $schoolB = School::factory()->create();

    Student::factory()->create(['school_id' => $schoolA->id, 'name' => 'Siswa Sekolah A']);
    Student::factory()->create(['school_id' => $schoolB->id, 'name' => 'Siswa Sekolah B']);

    $userA = User::factory()->create();
    $userA->syncSchoolRole($schoolA);

    $this->actingAs($userA);

    expect(Student::query()->pluck('name')->all())->toBe(['Siswa Sekolah A']);
});

test('panel siswa sekolah A tidak menampilkan data sekolah B', function () {
    $this->seed(RolePermissionSeeder::class);

    $schoolA = School::factory()->create();
    $schoolB = School::factory()->create();

    foreach ([$schoolA, $schoolB] as $school) {
        $school->schoolModules()->where('module', 'M02')->update(['is_enabled' => true]);
    }

    $studentA = Student::factory()->create(['school_id' => $schoolA->id, 'name' => 'Siswa Panel Sekolah A']);
    Student::factory()->create(['school_id' => $schoolB->id, 'name' => 'Siswa Panel Sekolah B']);

    $operatorA = User::factory()->create();
    $operatorA->syncSchoolRole($schoolA, 'Operator Sekolah');

    $this->actingAs($operatorA);

    $this->get("/admin/{$schoolA->getKey()}/students")
        ->assertOk()
        ->assertSee($studentA->name)
        ->assertDontSee('Siswa Panel Sekolah B');

    $this->get("/admin/{$schoolB->getKey()}/students")
        ->assertNotFound();
});

test('tahun ajaran tertutup bersifat baca saja bagi operator', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $closedYear = AcademicYear::factory()->create([
        'school_id' => $school->id,
        'is_closed' => true,
    ]);
    $openYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $classGroup = ClassGroup::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $closedYear->id,
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    setPermissionsTeamId($school->getKey());

    expect($operator->can('update', $closedYear))->toBeFalse()
        ->and($operator->can('delete', $closedYear))->toBeFalse()
        ->and($operator->can('update', $classGroup))->toBeFalse()
        ->and($operator->can('update', $openYear))->toBeTrue();

    $student = Student::factory()->create(['school_id' => $school->id]);

    $this->actingAs($operator);

    expect(fn () => StudentClassHistory::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'class_group_id' => $classGroup->id,
        'academic_year_id' => $closedYear->id,
    ]))->toThrow(ValidationException::class);
});

test('atribut tambahan siswa tersimpan sebagai eav terbatas per sekolah', function () {
    $school = School::factory()->create();
    $student = Student::factory()->create(['school_id' => $school->id]);

    $definition = StudentAttributeDefinition::factory()->create([
        'school_id' => $school->id,
        'code' => 'ukuran_seragam_praktik',
        'name' => 'Ukuran Seragam Praktik',
        'type' => 'select',
    ]);

    StudentAttributeValue::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'student_attribute_definition_id' => $definition->id,
        'value' => 'XL',
    ]);

    expect($student->attributeValueForCode('ukuran_seragam_praktik'))->toBe('XL')
        ->and($definition->values()->count())->toBe(1);
});

test('atribut siswa yang sama tidak dapat diisi dua kali', function () {
    $school = School::factory()->create();
    $student = Student::factory()->create(['school_id' => $school->id]);
    $definition = StudentAttributeDefinition::factory()->create([
        'school_id' => $school->id,
        'code' => 'ukuran_seragam_praktik',
    ]);

    StudentAttributeValue::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'student_attribute_definition_id' => $definition->id,
        'value' => 'L',
    ]);

    expect(fn () => StudentAttributeValue::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'student_attribute_definition_id' => $definition->id,
        'value' => 'XL',
    ]))->toThrow(ValidationException::class);
});

test('form ubah siswa menolak atribut tambahan yang dipilih dua kali', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M02')->update(['is_enabled' => true]);
    $student = Student::factory()->create(['school_id' => $school->id]);
    $definition = StudentAttributeDefinition::factory()->create([
        'school_id' => $school->id,
        'code' => 'ukuran_seragam_praktik',
        'name' => 'Ukuran Seragam Praktik',
    ]);
    $value = StudentAttributeValue::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'student_attribute_definition_id' => $definition->id,
        'value' => 'L',
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(EditStudent::class, ['record' => $student->getKey()])
        ->set('data.attributeValues', [
            "record-{$value->id}" => [
                'id' => $value->id,
                'student_attribute_definition_id' => $definition->id,
                'value' => 'L',
            ],
            'record-baru' => [
                'student_attribute_definition_id' => $definition->id,
                'value' => 'XL',
            ],
        ])
        ->call('save')
        ->assertHasFormErrors([
            'attributeValues.record-baru.student_attribute_definition_id' => 'Atribut ini sudah dipilih pada baris lain. Setiap atribut hanya boleh diisi satu kali untuk satu siswa.',
        ]);

    expect($student->attributeValues()->count())->toBe(1)
        ->and($value->fresh()->value)->toBe('L')
        ->and(StudentAttributeValue::query()->where('value', 'XL')->exists())->toBeFalse();
});

test('form semester menolak urutan yang sama dalam tahun ajaran yang sama', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M02')->update(['is_enabled' => true]);
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    Semester::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $academicYear->id,
        'name' => 'Semester Ganjil',
        'sequence' => 1,
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateSemester::class)
        ->fillForm([
            'academic_year_id' => $academicYear->id,
            'name' => 'Ganjil Baru',
            'sequence' => 1,
        ])
        ->call('create')
        ->assertHasFormErrors(['sequence' => 'unique']);

    expect(Semester::query()->count())->toBe(1);
});

test('form GTK menolak akun login yang sudah dipakai GTK lain', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M02')->update(['is_enabled' => true]);
    $account = User::factory()->create();
    Teacher::factory()->create([
        'school_id' => $school->id,
        'user_id' => $account->id,
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateTeacher::class)
        ->fillForm([
            'name' => 'GTK Baru',
            'type' => 'guru',
            'user_id' => $account->id,
        ])
        ->call('create')
        ->assertHasFormErrors(['user_id' => 'unique']);

    expect(Teacher::query()->count())->toBe(1);
});

test('relation manager wali menolak akun portal yang sama untuk siswa yang sama', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M02')->update(['is_enabled' => true]);
    $student = Student::factory()->create(['school_id' => $school->id]);
    $parentAccount = User::factory()->create();
    StudentGuardian::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'user_id' => $parentAccount->id,
        'name' => 'Wali Pertama',
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(GuardiansRelationManager::class, [
        'ownerRecord' => $student,
        'pageClass' => EditStudent::class,
    ])
        ->callTableAction(CreateAction::class, data: [
            'name' => 'Wali Duplikat',
            'user_id' => $parentAccount->id,
        ])
        ->assertHasFormErrors([
            'user_id' => 'Akun orang tua ini sudah terhubung dengan siswa tersebut.',
        ]);

    expect($student->guardians()->count())->toBe(1);
});

test('relation manager riwayat rombel menolak tahun ajaran yang sama untuk siswa yang sama', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M02')->update(['is_enabled' => true]);
    $student = Student::factory()->create(['school_id' => $school->id]);
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $classGroup = ClassGroup::factory()->create([
        'school_id' => $school->id,
        'academic_year_id' => $academicYear->id,
    ]);
    StudentClassHistory::factory()->create([
        'school_id' => $school->id,
        'student_id' => $student->id,
        'class_group_id' => $classGroup->id,
        'academic_year_id' => $academicYear->id,
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(ClassHistoriesRelationManager::class, [
        'ownerRecord' => $student,
        'pageClass' => EditStudent::class,
    ])
        ->callTableAction(CreateAction::class, data: [
            'academic_year_id' => $academicYear->id,
            'class_group_id' => $classGroup->id,
        ])
        ->assertHasFormErrors([
            'academic_year_id' => 'Siswa ini sudah memiliki riwayat rombel pada tahun ajaran tersebut.',
        ]);

    expect($student->classHistories()->count())->toBe(1);
});

test('label wajib diisi dan jejak navigasi untuk pembaca layar berbahasa Indonesia', function () {
    app()->setLocale('id');

    expect(__('filament::components/required-mark.label'))->toBe('(wajib diisi)')
        ->and(__('filament::components/breadcrumbs.label'))->toBe('Jejak Navigasi');
});

test('form jadwal pelajaran menolak guru yang bentrok pada hari dan jam yang sama', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M02')->update(['is_enabled' => true]);
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $teacher = Teacher::factory()->create(['school_id' => $school->id]);
    $subject = Subject::factory()->create(['school_id' => $school->id]);
    $classA = ClassGroup::factory()->create(['school_id' => $school->id, 'academic_year_id' => $academicYear->id]);
    $classB = ClassGroup::factory()->create(['school_id' => $school->id, 'academic_year_id' => $academicYear->id]);
    LessonSchedule::factory()->create([
        'school_id' => $school->id,
        'class_group_id' => $classA->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'academic_year_id' => $academicYear->id,
        'semester_id' => null,
        'day_of_week' => 1,
        'start_time' => '07:00:00',
        'end_time' => '08:30:00',
        'room' => 'Lab 1',
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateLessonSchedule::class)
        ->fillForm([
            'class_group_id' => $classB->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'academic_year_id' => $academicYear->id,
            'day_of_week' => 1,
            'start_time' => '07:30',
            'end_time' => '08:30',
            'room' => 'Lab 2',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'teacher_id' => 'Guru ini sudah memiliki jadwal mengajar lain yang bentrok pada hari dan jam tersebut.',
        ]);

    expect(LessonSchedule::query()->count())->toBe(1);
});

test('form jadwal pelajaran menolak rombel yang bentrok pada hari dan jam yang sama', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M02')->update(['is_enabled' => true]);
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $teacherA = Teacher::factory()->create(['school_id' => $school->id]);
    $teacherB = Teacher::factory()->create(['school_id' => $school->id]);
    $subject = Subject::factory()->create(['school_id' => $school->id]);
    $classGroup = ClassGroup::factory()->create(['school_id' => $school->id, 'academic_year_id' => $academicYear->id]);
    LessonSchedule::factory()->create([
        'school_id' => $school->id,
        'class_group_id' => $classGroup->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacherA->id,
        'academic_year_id' => $academicYear->id,
        'semester_id' => null,
        'day_of_week' => 2,
        'start_time' => '07:00:00',
        'end_time' => '08:30:00',
        'room' => 'Lab 1',
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateLessonSchedule::class)
        ->fillForm([
            'class_group_id' => $classGroup->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacherB->id,
            'academic_year_id' => $academicYear->id,
            'day_of_week' => 2,
            'start_time' => '08:00',
            'end_time' => '09:00',
            'room' => 'Lab 2',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'class_group_id' => 'Rombel ini sudah memiliki jadwal lain yang bentrok pada hari dan jam tersebut.',
        ]);

    expect(LessonSchedule::query()->count())->toBe(1);
});

test('form jadwal pelajaran menolak ruang yang bentrok pada hari dan jam yang sama', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M02')->update(['is_enabled' => true]);
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $teacherA = Teacher::factory()->create(['school_id' => $school->id]);
    $teacherB = Teacher::factory()->create(['school_id' => $school->id]);
    $subject = Subject::factory()->create(['school_id' => $school->id]);
    $classA = ClassGroup::factory()->create(['school_id' => $school->id, 'academic_year_id' => $academicYear->id]);
    $classB = ClassGroup::factory()->create(['school_id' => $school->id, 'academic_year_id' => $academicYear->id]);
    LessonSchedule::factory()->create([
        'school_id' => $school->id,
        'class_group_id' => $classA->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacherA->id,
        'academic_year_id' => $academicYear->id,
        'semester_id' => null,
        'day_of_week' => 3,
        'start_time' => '07:00:00',
        'end_time' => '08:30:00',
        'room' => 'Lab Komputer',
    ]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateLessonSchedule::class)
        ->fillForm([
            'class_group_id' => $classB->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacherB->id,
            'academic_year_id' => $academicYear->id,
            'day_of_week' => 3,
            'start_time' => '08:00',
            'end_time' => '09:00',
            'room' => 'lab komputer',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'room' => 'Ruang/bengkel ini sudah digunakan jadwal lain pada hari dan jam tersebut.',
        ]);

    expect(LessonSchedule::query()->count())->toBe(1);
});

test('form jadwal pelajaran menolak jam selesai sebelum jam mulai', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M02')->update(['is_enabled' => true]);
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $teacher = Teacher::factory()->create(['school_id' => $school->id]);
    $subject = Subject::factory()->create(['school_id' => $school->id]);
    $classGroup = ClassGroup::factory()->create(['school_id' => $school->id, 'academic_year_id' => $academicYear->id]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateLessonSchedule::class)
        ->fillForm([
            'class_group_id' => $classGroup->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'academic_year_id' => $academicYear->id,
            'day_of_week' => 1,
            'start_time' => '07:00',
            'end_time' => '06:00',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'end_time' => 'Jam selesai harus setelah jam mulai.',
        ]);

    expect(LessonSchedule::query()->count())->toBe(0);
});

test('form jurnal mengajar menolak jam selesai sebelum jam mulai', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M04')->update(['is_enabled' => true]);
    $academicYear = AcademicYear::factory()->create(['school_id' => $school->id]);
    $teacher = Teacher::factory()->create(['school_id' => $school->id]);
    $subject = Subject::factory()->create(['school_id' => $school->id]);
    $classGroup = ClassGroup::factory()->create(['school_id' => $school->id, 'academic_year_id' => $academicYear->id]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateTeachingJournal::class)
        ->fillForm([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_group_id' => $classGroup->id,
            'academic_year_id' => $academicYear->id,
            'journal_date' => '2026-12-10',
            'starts_at' => '09:00',
            'ends_at' => '08:00',
            'material' => 'Materi uji',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'ends_at' => 'Jam selesai harus setelah jam mulai.',
        ]);

    expect(TeachingJournal::query()->count())->toBe(0);
});

test('form tahun ajaran menolak tanggal selesai sebelum tanggal mulai', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M02')->update(['is_enabled' => true]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);
    setPermissionsTeamId($school->getKey());
    Filament::setTenant($school);

    Livewire::test(CreateAcademicYear::class)
        ->fillForm([
            'name' => '2030/2031',
            'starts_on' => '2031-07-01',
            'ends_on' => '2030-06-30',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'ends_on' => 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.',
        ]);

    expect(AcademicYear::query()->count())->toBe(0);
});

test('impor dapodik siswa membuat memperbarui dan melaporkan baris bermasalah', function () {
    $school = School::factory()->create();

    $path = tempnam(sys_get_temp_dir(), 'dapodik-siswa-').'.csv';
    file_put_contents($path, implode("\n", [
        'NISN,Nama,Jenis Kelamin,Tanggal Lahir',
        '0012345678,Budi Satu,Laki-laki,17/05/2010',
        '0012345679,Sari Dua,Perempuan,2010-06-01',
        '0012345680,,L,2010-01-01',
    ]));

    try {
        $service = app(DapodikImportService::class);

        $first = $service->importStudents($school, $path);

        expect($first['created'])->toBe(2)
            ->and($first['updated'])->toBe(0)
            ->and($first['errors'])->toHaveCount(1)
            ->and($first['errors'][0]['baris'])->toBe(4);

        $student = Student::query()->where('nisn', '0012345678')->firstOrFail();

        expect($student->name)->toBe('Budi Satu')
            ->and($student->gender)->toBe('L')
            ->and($student->birth_date?->format('Y-m-d'))->toBe('2010-05-17');

        $second = $service->importStudents($school, $path);

        expect($second['created'])->toBe(0)
            ->and($second['updated'])->toBe(2)
            ->and(Student::query()->count())->toBe(2);
    } finally {
        @unlink($path);
    }
});

test('impor dapodik gtk memetakan jenis guru dan tendik', function () {
    $school = School::factory()->create();

    $path = tempnam(sys_get_temp_dir(), 'dapodik-gtk-').'.csv';
    file_put_contents($path, implode("\n", [
        'Nama,NIP,Jenis GTK,Jenis Kelamin',
        'Guru Satu,198001012005011001,Guru,Laki-laki',
        'Tendik Satu,198505022010012002,Tenaga Kependidikan,Perempuan',
    ]));

    try {
        $report = app(DapodikImportService::class)->importTeachers($school, $path);

        expect($report['created'])->toBe(2)
            ->and($report['errors'])->toBe([])
            ->and(Teacher::query()->where('employee_number', '198001012005011001')->value('type'))->toBe('guru')
            ->and(Teacher::query()->where('employee_number', '198505022010012002')->value('type'))->toBe('tendik');
    } finally {
        @unlink($path);
    }
});

test('halaman impor dapodik dapat dibuka operator sekolah', function () {
    $this->seed(RolePermissionSeeder::class);

    $school = School::factory()->create();
    $school->schoolModules()->where('module', 'M02')->update(['is_enabled' => true]);

    $operator = User::factory()->create();
    $operator->syncSchoolRole($school, 'Operator Sekolah');

    $this->actingAs($operator);

    $this->get("/admin/{$school->getKey()}/import-dapodik")
        ->assertOk()
        ->assertSee('Impor Dapodik');
});

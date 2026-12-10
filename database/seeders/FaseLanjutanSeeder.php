<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Assessor;
use App\Models\AttendanceSetting;
use App\Models\ClassGroup;
use App\Models\CocurricularAssessment;
use App\Models\CocurricularDimension;
use App\Models\CompetencyScheme;
use App\Models\CompetencyTest;
use App\Models\CompetencyTestParticipant;
use App\Models\ConsumableMaterial;
use App\Models\ConsumableUsage;
use App\Models\ExpertiseConcentration;
use App\Models\FeeType;
use App\Models\GraduateTracer;
use App\Models\Industry;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\MonitoringVisit;
use App\Models\Partnership;
use App\Models\PklAssessment;
use App\Models\PklJournal;
use App\Models\PklPlacement;
use App\Models\ProductionAssignment;
use App\Models\School;
use App\Models\SchoolModule;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentBill;
use App\Models\StudentGrade;
use App\Models\StudentGuardian;
use App\Models\StudentPayment;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\TeachingAssignment;
use App\Models\TeachingJournal;
use App\Models\TefaCompetencyAssessment;
use App\Models\TefaOrder;
use App\Models\TefaOrderItem;
use App\Models\TefaProduct;
use App\Models\ToolLoan;
use App\Models\User;
use App\Models\Workshop;
use App\Models\WorkshopTool;
use App\Services\StudentBillingService;
use Illuminate\Database\Seeder;

class FaseLanjutanSeeder extends Seeder
{
    public function run(): void
    {
        foreach (School::query()->orderBy('id')->get() as $school) {
            $this->seedSchool($school);
        }
    }

    protected function seedSchool(School $school): void
    {
        $schoolId = (int) $school->id;

        foreach (['M03', 'M04', 'M05', 'M06', 'M07', 'M08', 'M09', 'M10', 'M11', 'M12'] as $module) {
            SchoolModule::query()
                ->where('school_id', $schoolId)
                ->where('module', $module)
                ->firstOrCreate(
                    ['school_id' => $schoolId, 'module' => $module],
                    ['is_enabled' => true],
                )
                ->forceFill(['is_enabled' => true])
                ->save();
        }

        $academicYear = AcademicYear::query()->where('school_id', $schoolId)->orderByDesc('is_active')->firstOrFail();
        $semester = $academicYear->semesters()->where('is_active', true)->first();
        $classGroup = ClassGroup::query()->where('school_id', $schoolId)->first();
        $students = Student::query()->where('school_id', $schoolId)->orderBy('id')->get();
        $teachers = Teacher::query()->where('school_id', $schoolId)->orderBy('id')->get();
        $concentration = ExpertiseConcentration::query()->where('school_id', $schoolId)->first();
        $firstStudent = $students->first();
        $firstTeacher = $teachers->first();

        $industry = Industry::firstOrCreate(
            ['school_id' => $schoolId, 'name' => 'PT Contoh Industri Nusantara'],
            [
                'business_field' => 'Manufaktur',
                'address' => 'Kawasan Industri Contoh Blok A1',
                'contact_person' => 'Pembimbing Industri Contoh',
                'phone' => '0215550200'.$schoolId,
                'email' => "industri{$schoolId}@contoh.id",
                'quota' => 10,
                'is_active' => true,
            ],
        );

        $partnership = Partnership::firstOrCreate(
            ['school_id' => $schoolId, 'industry_id' => $industry->id, 'title' => 'Kerja Sama PKL dan Rekrutmen'],
            [
                'agreement_number' => "MoU-2026-00{$schoolId}",
                'starts_on' => '2026-01-05',
                'ends_on' => '2028-01-04',
                'is_active' => true,
            ],
        );

        $placement = null;

        if ($firstStudent !== null) {
            $placement = PklPlacement::firstOrCreate(
                [
                    'student_id' => $firstStudent->id,
                    'academic_year_id' => $academicYear->id,
                    'semester_id' => $semester?->id,
                ],
                [
                    'school_id' => $schoolId,
                    'industry_id' => $industry->id,
                    'partnership_id' => $partnership->id,
                    'school_supervisor_teacher_id' => $firstTeacher?->id,
                    'industry_supervisor_name' => 'Pembimbing Industri Contoh',
                    'industry_supervisor_phone' => '0215550200'.$schoolId,
                    'starts_on' => '2026-07-13',
                    'ends_on' => '2026-10-13',
                    'status' => 'berlangsung',
                ],
            );

            PklJournal::firstOrCreate(
                ['pkl_placement_id' => $placement->id, 'journal_date' => '2026-07-14'],
                [
                    'school_id' => $schoolId,
                    'activities' => 'Membantu persiapan bahan praktik dan membersihkan area kerja bengkel produksi.',
                    'location_name' => $industry->name,
                    'industry_validation_status' => 'divalidasi',
                    'industry_validated_at' => now(),
                    'school_validation_status' => 'menunggu',
                ],
            );

            if ($firstTeacher !== null) {
                MonitoringVisit::firstOrCreate(
                    ['pkl_placement_id' => $placement->id, 'teacher_id' => $firstTeacher->id, 'visit_date' => '2026-07-14'],
                    [
                        'school_id' => $schoolId,
                        'notes' => 'Siswa mengikuti arahan pembimbing industri dan mematuhi keselamatan kerja.',
                        'student_condition' => 'Baik',
                    ],
                );
            }

            PklAssessment::firstOrCreate(
                ['pkl_placement_id' => $placement->id, 'assessor_type' => 'industri'],
                [
                    'school_id' => $schoolId,
                    'assessor_name' => 'Pembimbing Industri Contoh',
                    'component_scores' => [
                        ['komponen' => 'Disiplin', 'nilai' => 90],
                        ['komponen' => 'Keterampilan Teknis', 'nilai' => 86],
                    ],
                    'overall_score' => '88.00',
                    'assessed_at' => '2026-07-14',
                ],
            );
        }

        AttendanceSetting::firstOrCreate(
            ['school_id' => $schoolId],
            [
                'student_mode' => 'harian',
                'teacher_location_validation_enabled' => false,
                'check_in_start' => '06:30:00',
                'check_in_end' => '07:30:00',
            ],
        );

        foreach ($students as $student) {
            StudentAttendance::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'attendance_date' => now()->toDateString(),
                    'subject_id' => null,
                ],
                [
                    'school_id' => $schoolId,
                    'class_group_id' => $classGroup?->id,
                    'academic_year_id' => $academicYear->id,
                    'semester_id' => $semester?->id,
                    'status' => 'hadir',
                    'arrives_at' => '07:00:00',
                ],
            );
        }

        foreach ($teachers as $teacher) {
            TeacherAttendance::firstOrCreate(
                ['teacher_id' => $teacher->id, 'attendance_date' => now()->toDateString()],
                [
                    'school_id' => $schoolId,
                    'status' => 'hadir',
                    'check_in_at' => '07:00:00',
                    'check_out_at' => '15:00:00',
                ],
            );
        }

        $firstAssignment = TeachingAssignment::query()->where('school_id', $schoolId)->first();

        if ($firstAssignment !== null) {
            TeachingJournal::firstOrCreate(
                [
                    'teacher_id' => $firstAssignment->teacher_id,
                    'subject_id' => $firstAssignment->subject_id,
                    'class_group_id' => $firstAssignment->class_group_id,
                    'journal_date' => now()->toDateString(),
                    'starts_at' => '07:00:00',
                ],
                [
                    'school_id' => $schoolId,
                    'academic_year_id' => $academicYear->id,
                    'semester_id' => $semester?->id,
                    'ends_at' => '08:30:00',
                    'material' => 'Dasar-dasar keselamatan dan kesehatan kerja di bengkel.',
                    'activities' => 'Penjelasan teori dilanjutkan praktik pemeriksaan alat.',
                ],
            );
        }

        $firstSubject = Subject::query()->where('school_id', $schoolId)->first();

        if ($firstStudent !== null && $firstSubject !== null) {
            StudentGrade::firstOrCreate(
                [
                    'student_id' => $firstStudent->id,
                    'subject_id' => $firstSubject->id,
                    'academic_year_id' => $academicYear->id,
                    'semester_id' => $semester?->id,
                    'type' => 'sumatif',
                ],
                [
                    'school_id' => $schoolId,
                    'class_group_id' => $classGroup?->id,
                    'teacher_id' => $firstTeacher?->id,
                    'score' => '88.00',
                    'assessed_at' => now()->toDateString(),
                ],
            );
        }

        $dimension = CocurricularDimension::firstOrCreate(
            ['school_id' => $schoolId, 'code' => 'gotong_royong'],
            [
                'name' => 'Gotong Royong',
                'description' => 'Dimensi kokurikuler contoh dari Permendikdasmen Nomor 13 Tahun 2025.',
                'rubric_levels' => ['Sangat Baik', 'Baik', 'Cukup', 'Perlu Bimbingan'],
                'sort_order' => 1,
            ],
        );

        if ($firstStudent !== null) {
            CocurricularAssessment::firstOrCreate(
                [
                    'student_id' => $firstStudent->id,
                    'cocurricular_dimension_id' => $dimension->id,
                    'academic_year_id' => $academicYear->id,
                    'semester_id' => $semester?->id,
                ],
                [
                    'school_id' => $schoolId,
                    'predicate' => 'Baik',
                    'score' => '85.00',
                    'assessed_at' => now()->toDateString(),
                ],
            );
        }

        $vacancy = JobVacancy::firstOrCreate(
            ['school_id' => $schoolId, 'title' => 'Operator Produksi Junior'],
            [
                'industry_id' => $industry->id,
                'description' => 'Mengoperasikan mesin produksi dasar dengan supervisi.',
                'requirements' => 'Lulusan SMK konsentrasi terkait, disiplin, dan mampu membaca gambar teknik dasar.',
                'location' => $industry->address,
                'employment_type' => 'Tetap',
                'application_deadline' => now()->addMonth()->toDateString(),
                'is_published' => true,
            ],
        );

        if ($firstStudent !== null) {
            JobApplication::firstOrCreate(
                ['job_vacancy_id' => $vacancy->id, 'student_id' => $firstStudent->id],
                [
                    'school_id' => $schoolId,
                    'applicant_name' => $firstStudent->name,
                    'applicant_email' => $firstStudent->email,
                    'applicant_phone' => $firstStudent->phone,
                    'status' => 'diproses',
                    'applied_at' => now(),
                ],
            );

            GraduateTracer::firstOrCreate(
                ['student_id' => $firstStudent->id, 'graduation_year' => 2026],
                [
                    'school_id' => $schoolId,
                    'employment_status' => 'bekerja',
                    'employer_name' => $industry->name,
                    'salary_range' => 'Rp3-5 juta',
                    'surveyed_at' => now()->toDateString(),
                ],
            );
        }

        $scheme = CompetencyScheme::firstOrCreate(
            ['school_id' => $schoolId, 'code' => 'UKK-TPM-2026'],
            [
                'expertise_concentration_id' => $concentration?->id,
                'name' => 'Uji Kompetensi Teknik Pemesinan',
                'description' => 'Skema uji kompetensi contoh konsentrasi Teknik Pemesinan.',
            ],
        );

        $assessor = Assessor::firstOrCreate(
            ['school_id' => $schoolId, 'name' => 'Asesor Contoh'],
            [
                'type' => 'eksternal',
                'organization' => 'LSP Contoh',
                'expertise' => 'Teknik Pemesinan',
            ],
        );

        $competencyTest = CompetencyTest::firstOrCreate(
            [
                'competency_scheme_id' => $scheme->id,
                'academic_year_id' => $academicYear->id,
                'semester_id' => $semester?->id,
            ],
            [
                'school_id' => $schoolId,
                'starts_on' => now()->addWeeks(2)->toDateString(),
                'ends_on' => now()->addWeeks(2)->toDateString(),
                'location' => $school->name,
                'quota' => 30,
            ],
        );

        if ($firstStudent !== null) {
            CompetencyTestParticipant::firstOrCreate(
                ['competency_test_id' => $competencyTest->id, 'student_id' => $firstStudent->id],
                [
                    'school_id' => $schoolId,
                    'assessor_id' => $assessor->id,
                    'result_status' => 'lulus',
                    'score' => '86.00',
                    'certificate_number' => "SERT-UKK-2026-{$schoolId}001",
                ],
            );
        }

        $workshop = Workshop::firstOrCreate(
            ['school_id' => $schoolId, 'name' => 'Bengkel Pemesinan'],
            [
                'type' => 'bengkel',
                'location' => 'Gedung Bengkel Utama',
                'manager_teacher_id' => $firstTeacher?->id,
            ],
        );

        $tool = WorkshopTool::firstOrCreate(
            ['school_id' => $schoolId, 'code' => 'ALAT-BUBUT-01'],
            [
                'workshop_id' => $workshop->id,
                'name' => 'Mesin Bubut Manual',
                'brand' => 'Contoh',
                'condition' => 'baik',
                'quantity' => 3,
                'purchase_year' => 2024,
            ],
        );

        if ($firstStudent !== null) {
            ToolLoan::firstOrCreate(
                ['workshop_tool_id' => $tool->id, 'student_id' => $firstStudent->id],
                [
                    'school_id' => $schoolId,
                    'borrower_type' => 'siswa',
                    'borrower_name' => $firstStudent->name,
                    'borrowed_at' => now(),
                    'due_at' => now()->addDays(3),
                    'status' => 'dipinjam',
                ],
            );
        }

        $material = ConsumableMaterial::firstOrCreate(
            ['school_id' => $schoolId, 'code' => 'BAHAN-BAJA-01'],
            [
                'workshop_id' => $workshop->id,
                'name' => 'Baja Batangan',
                'unit' => 'meter',
                'stock' => '50.00',
                'minimum_stock' => '10.00',
            ],
        );

        ConsumableUsage::firstOrCreate(
            [
                'consumable_material_id' => $material->id,
                'class_group_id' => $classGroup?->id,
                'used_at' => now()->toDateString(),
                'quantity_used' => '2.50',
            ],
            [
                'school_id' => $schoolId,
                'used_by_name' => $firstTeacher?->name,
            ],
        );

        $product = TefaProduct::firstOrCreate(
            ['school_id' => $schoolId, 'code' => 'TEFA-001'],
            [
                'expertise_concentration_id' => $concentration?->id,
                'name' => 'Jasa Pemesinan Presisi',
                'type' => 'jasa',
                'price' => '500000.00',
                'unit' => 'paket',
                'is_active' => true,
            ],
        );

        $order = TefaOrder::firstOrCreate(
            ['school_id' => $schoolId, 'code' => "ORD-2026-00{$schoolId}"],
            [
                'customer_name' => 'Pelanggan Contoh',
                'customer_type' => 'eksternal',
                'order_date' => now()->toDateString(),
                'due_date' => now()->addWeeks(2)->toDateString(),
                'status' => 'produksi',
            ],
        );

        TefaOrderItem::firstOrCreate(
            ['tefa_order_id' => $order->id, 'tefa_product_id' => $product->id],
            [
                'school_id' => $schoolId,
                'quantity' => 2,
                'unit_price' => '0.00',
            ],
        );

        if ($firstStudent !== null) {
            $assignment = ProductionAssignment::firstOrCreate(
                ['tefa_order_id' => $order->id, 'student_id' => $firstStudent->id],
                [
                    'school_id' => $schoolId,
                    'supervisor_teacher_id' => $firstTeacher?->id,
                    'task' => 'Memproduksi komponen pesanan sesuai gambar kerja',
                    'starts_on' => now()->toDateString(),
                    'ends_on' => now()->addWeek()->toDateString(),
                    'status' => 'berlangsung',
                ],
            );

            TefaCompetencyAssessment::firstOrCreate(
                ['production_assignment_id' => $assignment->id, 'competency_name' => 'Pengoperasian Mesin Bubut'],
                [
                    'school_id' => $schoolId,
                    'student_id' => $firstStudent->id,
                    'score' => '88.00',
                    'assessed_at' => now()->toDateString(),
                ],
            );
        }

        $feeType = FeeType::firstOrCreate(
            ['school_id' => $schoolId, 'academic_year_id' => $academicYear->id, 'code' => 'SPP'],
            [
                'name' => 'SPP Bulanan',
                'amount' => '350000.00',
            ],
        );

        if ($classGroup !== null) {
            app(StudentBillingService::class)->generateForClassGroup($classGroup, $feeType, now()->addMonth()->toDateString());
        }

        $firstBill = StudentBill::query()->where('school_id', $schoolId)->orderBy('id')->first();

        if ($firstBill !== null && $firstBill->payments()->count() === 0) {
            $operator = User::query()->where('email', "operator.smk{$schoolId}@contoh.id")->first();

            StudentPayment::create([
                'school_id' => $schoolId,
                'student_bill_id' => $firstBill->id,
                'recorded_by_user_id' => $operator?->id,
                'amount' => $firstBill->amount,
                'paid_at' => now(),
                'method' => 'transfer',
            ]);
        }

        if ($schoolId === 1 && $firstStudent !== null) {
            $parentUser = User::query()->where('email', 'orangtua@contoh.id')->first()
                ?? User::factory()->create([
                    'name' => 'Orang Tua Siswa Contoh',
                    'username' => 'orangtua',
                    'email' => 'orangtua@contoh.id',
                ]);

            $parentUser->syncSchoolRole($school, 'Orang Tua');

            StudentGuardian::firstOrCreate(
                ['student_id' => $firstStudent->id, 'user_id' => $parentUser->id],
                [
                    'school_id' => $schoolId,
                    'name' => 'Orang Tua Siswa Contoh',
                    'relation' => 'Ibu',
                    'phone' => '081200000099',
                    'email' => 'orangtua@contoh.id',
                    'is_emergency_contact' => true,
                ],
            );
        }

        Announcement::firstOrCreate(
            ['school_id' => $schoolId, 'title' => 'Pengumuman Tahun Ajaran 2026/2027'],
            [
                'body' => 'Pembelajaran tahun ajaran 2026/2027 dimulai pada 13 Juli 2026. Siswa diharapkan hadir tepat waktu.',
                'audience' => 'semua',
                'published_at' => now(),
                'is_published' => true,
            ],
        );
    }
}

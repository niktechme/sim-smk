<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassGroup;
use App\Models\ExpertiseConcentration;
use App\Models\ExpertiseProgram;
use App\Models\FieldOfExpertise;
use App\Models\LessonSchedule;
use App\Models\School;
use App\Models\SchoolModule;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentAttributeDefinition;
use App\Models\StudentAttributeValue;
use App\Models\StudentClassHistory;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterAkademikSeeder extends Seeder
{
    public function run(): void
    {
        foreach (School::query()->orderBy('id')->get() as $school) {
            $this->seedSchool((int) $school->id);
        }
    }

    protected function seedSchool(int $schoolId): void
    {
        $school = School::query()->findOrFail($schoolId);

        SchoolModule::query()
            ->where('school_id', $schoolId)
            ->where('module', 'M02')
            ->firstOrCreate(
                ['school_id' => $schoolId, 'module' => 'M02'],
                ['is_enabled' => true],
            )
            ->forceFill(['is_enabled' => true])
            ->save();

        $academicYear = AcademicYear::firstOrCreate(
            ['school_id' => $schoolId, 'name' => '2026/2027'],
            [
                'starts_on' => '2026-07-13',
                'ends_on' => '2027-06-30',
                'is_active' => true,
                'is_closed' => false,
            ],
        );

        $semesterGanjil = Semester::firstOrCreate(
            ['academic_year_id' => $academicYear->id, 'sequence' => 1],
            [
                'school_id' => $schoolId,
                'name' => 'Semester Ganjil',
                'starts_on' => '2026-07-13',
                'ends_on' => '2026-12-19',
                'is_active' => true,
                'is_closed' => false,
            ],
        );

        Semester::firstOrCreate(
            ['academic_year_id' => $academicYear->id, 'sequence' => 2],
            [
                'school_id' => $schoolId,
                'name' => 'Semester Genap',
                'starts_on' => '2027-01-04',
                'ends_on' => '2027-06-30',
                'is_active' => false,
                'is_closed' => false,
            ],
        );

        $field = FieldOfExpertise::firstOrCreate(
            ['school_id' => $schoolId, 'code' => 'TR'],
            ['name' => 'Teknologi dan Rekayasa'],
        );

        $program = ExpertiseProgram::firstOrCreate(
            ['school_id' => $schoolId, 'field_of_expertise_id' => $field->id, 'name' => 'Teknik Mesin'],
            ['code' => 'TM'],
        );

        $concentration = ExpertiseConcentration::firstOrCreate(
            ['school_id' => $schoolId, 'expertise_program_id' => $program->id, 'name' => 'Teknik Pemesinan'],
            ['code' => 'TPM'],
        );

        $linkedUser = User::query()->where('email', 'multi.sekolah@contoh.id')->first();

        $homeroomTeacher = Teacher::firstOrCreate(
            ['school_id' => $schoolId, 'employee_number' => '198001012005011001'],
            [
                'user_id' => $schoolId === 1 ? $linkedUser?->id : null,
                'expertise_concentration_id' => $concentration->id,
                'name' => 'Guru Contoh Teknik Mesin',
                'type' => 'guru',
                'gender' => 'L',
                'email' => "guru-teknik-{$schoolId}@contoh.id",
                'phone' => '08120000000'.$schoolId,
                'is_active' => true,
            ],
        );

        $secondTeacher = Teacher::firstOrCreate(
            ['school_id' => $schoolId, 'employee_number' => '198505022010012002'],
            [
                'name' => 'Guru Contoh Matematika',
                'type' => 'guru',
                'gender' => 'P',
                'email' => "guru-matematika-{$schoolId}@contoh.id",
                'phone' => '08120000001'.$schoolId,
                'is_active' => true,
            ],
        );

        $classGroup = ClassGroup::firstOrCreate(
            ['academic_year_id' => $academicYear->id, 'name' => 'X TPM 1'],
            [
                'school_id' => $schoolId,
                'expertise_concentration_id' => $concentration->id,
                'homeroom_teacher_id' => $homeroomTeacher->id,
                'grade_level' => 'X',
                'capacity' => 36,
            ],
        );

        $mathSubject = Subject::firstOrCreate(
            ['school_id' => $schoolId, 'code' => 'MAT-X'],
            [
                'name' => 'Matematika',
                'subject_group' => 'umum',
                'grade_level' => 'X',
                'weekly_hours' => 4,
            ],
        );

        $vocationalSubject = Subject::firstOrCreate(
            ['school_id' => $schoolId, 'code' => 'TPM-DASAR-X'],
            [
                'expertise_concentration_id' => $concentration->id,
                'name' => 'Teknik Pemesinan Dasar',
                'subject_group' => 'kejuruan',
                'grade_level' => 'X',
                'weekly_hours' => 6,
            ],
        );

        $attributeDefinition = StudentAttributeDefinition::firstOrCreate(
            ['school_id' => $schoolId, 'code' => 'ukuran_seragam_praktik'],
            [
                'name' => 'Ukuran Seragam Praktik',
                'type' => 'select',
                'is_required' => false,
                'sort_order' => 1,
            ],
        );

        $studentNames = [
            ['name' => 'Siswa Contoh Satu', 'gender' => 'L', 'nis' => "100{$schoolId}01", 'nisn' => "00{$schoolId}2026001"],
            ['name' => 'Siswa Contoh Dua', 'gender' => 'P', 'nis' => "100{$schoolId}02", 'nisn' => "00{$schoolId}2026002"],
        ];

        foreach ($studentNames as $studentData) {
            $student = Student::firstOrCreate(
                ['school_id' => $schoolId, 'nisn' => $studentData['nisn']],
                [
                    'nis' => $studentData['nis'],
                    'name' => $studentData['name'],
                    'gender' => $studentData['gender'],
                    'birth_place' => 'Jakarta',
                    'birth_date' => '2010-05-17',
                    'address' => $school->address ?? 'Alamat contoh',
                    'is_active' => true,
                ],
            );

            StudentClassHistory::firstOrCreate(
                ['student_id' => $student->id, 'academic_year_id' => $academicYear->id],
                [
                    'school_id' => $schoolId,
                    'class_group_id' => $classGroup->id,
                    'enrolled_on' => '2026-07-13',
                ],
            );

            StudentAttributeValue::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'student_attribute_definition_id' => $attributeDefinition->id,
                ],
                [
                    'school_id' => $schoolId,
                    'value' => 'L',
                ],
            );
        }

        TeachingAssignment::firstOrCreate(
            [
                'teacher_id' => $homeroomTeacher->id,
                'subject_id' => $vocationalSubject->id,
                'class_group_id' => $classGroup->id,
                'academic_year_id' => $academicYear->id,
                'semester_id' => $semesterGanjil->id,
            ],
            [
                'school_id' => $schoolId,
                'weekly_hours' => 6,
            ],
        );

        TeachingAssignment::firstOrCreate(
            [
                'teacher_id' => $secondTeacher->id,
                'subject_id' => $mathSubject->id,
                'class_group_id' => $classGroup->id,
                'academic_year_id' => $academicYear->id,
                'semester_id' => $semesterGanjil->id,
            ],
            [
                'school_id' => $schoolId,
                'weekly_hours' => 4,
            ],
        );

        LessonSchedule::firstOrCreate(
            [
                'class_group_id' => $classGroup->id,
                'subject_id' => $vocationalSubject->id,
                'teacher_id' => $homeroomTeacher->id,
                'academic_year_id' => $academicYear->id,
                'semester_id' => $semesterGanjil->id,
                'day_of_week' => 1,
                'start_time' => '07:00:00',
                'end_time' => '09:30:00',
            ],
            [
                'school_id' => $schoolId,
                'room' => 'Bengkel Pemesinan 1',
            ],
        );
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Subjek izin dihasilkan Shield untuk resource Fase 1 sampai Fase 12.
     *
     * @var array<int, string>
     */
    protected array $subjects = [
        'Organization',
        'School',
        'User',
        'SchoolModule',
        'AuditLog',
        'Role',
        'AcademicYear',
        'Semester',
        'FieldOfExpertise',
        'ExpertiseProgram',
        'ExpertiseConcentration',
        'ClassGroup',
        'Student',
        'Teacher',
        'TeachingAssignment',
        'Subject',
        'LessonSchedule',
        'StudentAttributeDefinition',
        'Industry',
        'Partnership',
        'PklPlacement',
        'PklJournal',
        'MonitoringVisit',
        'PklAssessment',
        'AttendanceSetting',
        'StudentAttendance',
        'TeacherAttendance',
        'TeachingJournal',
        'StudentGrade',
        'CocurricularDimension',
        'CocurricularAssessment',
        'JobVacancy',
        'JobApplication',
        'GraduateTracer',
        'CompetencyScheme',
        'Assessor',
        'CompetencyTest',
        'CompetencyTestParticipant',
        'Workshop',
        'WorkshopTool',
        'ToolLoan',
        'ConsumableMaterial',
        'ConsumableUsage',
        'TefaProduct',
        'TefaOrder',
        'ProductionAssignment',
        'TefaCompetencyAssessment',
        'FeeType',
        'StudentBill',
        'StudentPayment',
        'Announcement',
    ];

    /**
     * @var array<int, string>
     */
    protected array $extraPermissions = [
        'View:ImportDapodik',
        'View:ExportErapor',
        'View:DasborYayasan',
    ];

    /**
     * @var array<int, string>
     */
    protected array $methods = [
        'ViewAny',
        'View',
        'Create',
        'Update',
        'Delete',
        'DeleteAny',
        'Restore',
        'ForceDelete',
        'ForceDeleteAny',
        'RestoreAny',
        'Replicate',
        'Reorder',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = $this->createPermissions();

        $rolePermissions = $this->rolePermissionMap($permissions);

        foreach ($rolePermissions as $roleName => $permissionNames) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
                'team_id' => null,
            ]);

            $role->syncPermissions($permissionNames);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * @return array<int, string>
     */
    protected function createPermissions(): array
    {
        $names = [];

        foreach ($this->subjects as $subject) {
            foreach ($this->methods as $method) {
                $name = "{$method}:{$subject}";

                Permission::firstOrCreate([
                    'name' => $name,
                    'guard_name' => 'web',
                ]);

                $names[] = $name;
            }
        }

        foreach ($this->extraPermissions as $name) {
            Permission::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]);

            $names[] = $name;
        }

        return $names;
    }

    /**
     * Peta peran Bab 3 dokumen Fase 0 ke izin resource seluruh modul.
     *
     * Baris "Guru dan Wali Kelas" serta "Kepala Bengkel atau Toolman" pada
     * Bab 3 dipisahkan menjadi peran Guru, Wali Kelas, Kepala Bengkel, dan
     * Toolman karena ketiganya menjalankan fungsi yang berbeda.
     *
     * @param  array<int, string>  $allPermissions
     * @return array<string, array<int, string>>
     */
    protected function rolePermissionMap(array $allPermissions): array
    {
        $view = fn (array $subjects): array => $this->permissionsFor($subjects, ['ViewAny', 'View']);

        $viewUpdate = fn (array $subjects): array => $this->permissionsFor($subjects, ['ViewAny', 'View', 'Update']);

        $full = fn (array $subjects): array => $this->permissionsFor($subjects, $this->methods);

        $schoolScopeView = array_merge(
            $view(['Organization', 'School', 'User', 'AuditLog']),
            $view(['SchoolModule']),
        );

        $masterView = $view([
            'AcademicYear', 'Semester', 'FieldOfExpertise', 'ExpertiseProgram',
            'ExpertiseConcentration', 'ClassGroup', 'Student', 'Teacher',
            'TeachingAssignment', 'Subject', 'LessonSchedule', 'StudentAttributeDefinition',
        ]);

        $laterSubjects = [
            'Industry', 'Partnership', 'PklPlacement', 'PklJournal', 'MonitoringVisit', 'PklAssessment',
            'AttendanceSetting', 'StudentAttendance', 'TeacherAttendance', 'TeachingJournal',
            'StudentGrade', 'CocurricularDimension', 'CocurricularAssessment',
            'JobVacancy', 'JobApplication', 'GraduateTracer',
            'CompetencyScheme', 'Assessor', 'CompetencyTest', 'CompetencyTestParticipant',
            'Workshop', 'WorkshopTool', 'ToolLoan', 'ConsumableMaterial', 'ConsumableUsage',
            'TefaProduct', 'TefaOrder', 'ProductionAssignment', 'TefaCompetencyAssessment',
            'FeeType', 'StudentBill', 'StudentPayment', 'Announcement',
        ];

        $import = ['View:ImportDapodik'];
        $export = ['View:ExportErapor'];
        $yayasanDashboard = ['View:DasborYayasan'];

        return [
            'Super Admin Platform' => $allPermissions,
            'Admin Yayasan' => array_merge(
                $viewUpdate(['Organization', 'School', 'AcademicYear', 'Semester', 'Industry', 'Partnership', 'Announcement']),
                $this->permissionsFor(['AcademicYear', 'Semester'], ['Create']),
                $view(['User', 'AuditLog']),
                $masterView,
                $view($laterSubjects),
                $import,
                $export,
                $yayasanDashboard,
            ),
            'Operator Sekolah' => array_merge(
                $view(['Organization', 'Role']),
                $viewUpdate(['School', 'AcademicYear', 'Semester']),
                $this->permissionsFor(['School', 'AcademicYear', 'Semester'], ['Create']),
                $full([
                    'User', 'SchoolModule', 'FieldOfExpertise', 'ExpertiseProgram',
                    'ExpertiseConcentration', 'ClassGroup', 'Student', 'Teacher',
                    'TeachingAssignment', 'Subject', 'LessonSchedule', 'StudentAttributeDefinition',
                ]),
                $full($laterSubjects),
                $view(['AuditLog']),
                $import,
                $export,
            ),
            'Kepala Sekolah' => array_merge(
                $schoolScopeView,
                $masterView,
                $viewUpdate(['AcademicYear', 'Semester', 'AttendanceSetting']),
                $view($laterSubjects),
                $export,
            ),
            'Wakasek Kurikulum' => array_merge(
                $schoolScopeView,
                $view(['FieldOfExpertise', 'ExpertiseProgram', 'ExpertiseConcentration', 'ClassGroup', 'Student', 'Teacher', 'StudentAttributeDefinition']),
                $viewUpdate(['AcademicYear', 'Semester']),
                $this->permissionsFor(['AcademicYear', 'Semester'], ['Create']),
                $full(['Subject', 'TeachingAssignment', 'LessonSchedule', 'StudentGrade', 'CocurricularDimension', 'CocurricularAssessment', 'TeachingJournal']),
                $view(['StudentAttendance', 'TeacherAttendance']),
                $import,
                $export,
            ),
            'Wakasek Kesiswaan' => array_merge(
                $schoolScopeView,
                $masterView,
                $viewUpdate(['Student', 'AttendanceSetting']),
                $full(['StudentAttendance']),
                $view(['TeacherAttendance', 'TeachingJournal', 'Announcement']),
            ),
            'Wakasek Hubungan Industri' => array_merge(
                $schoolScopeView,
                $view(['FieldOfExpertise', 'ExpertiseProgram', 'Teacher']),
                $viewUpdate(['ExpertiseConcentration']),
                $full(['Industry', 'Partnership', 'PklPlacement', 'MonitoringVisit']),
                $view(['PklJournal', 'PklAssessment', 'JobVacancy', 'JobApplication']),
            ),
            'Ketua Program Keahlian' => array_merge(
                $schoolScopeView,
                $view(['FieldOfExpertise', 'ExpertiseProgram', 'ClassGroup', 'Teacher', 'Subject', 'TeachingAssignment', 'LessonSchedule']),
                $viewUpdate(['ExpertiseConcentration', 'CompetencyScheme', 'TefaProduct']),
                $full(['CompetencyTest', 'CompetencyTestParticipant', 'ProductionAssignment', 'TefaCompetencyAssessment']),
                $view(['Assessor']),
            ),
            'Guru' => array_merge(
                $view(['Organization', 'School', 'User']),
                $view(['Student', 'Teacher', 'ClassGroup', 'Subject', 'TeachingAssignment', 'LessonSchedule', 'StudentAttendance', 'TeacherAttendance', 'StudentGrade', 'CocurricularAssessment']),
                $full(['TeachingJournal']),
                $this->permissionsFor(['StudentAttendance', 'StudentGrade'], ['Create', 'Update']),
            ),
            'Wali Kelas' => array_merge(
                $view(['Organization', 'School', 'User']),
                $view(['Student', 'Teacher', 'ClassGroup', 'Subject', 'TeachingAssignment', 'LessonSchedule', 'StudentAttendance', 'TeacherAttendance', 'StudentGrade', 'CocurricularAssessment', 'StudentBill']),
                $full(['TeachingJournal']),
                $this->permissionsFor(['StudentAttendance'], ['Create', 'Update']),
            ),
            'Guru Pembimbing PKL' => array_merge(
                $view(['Organization', 'School', 'User']),
                $view(['Student', 'Teacher', 'ClassGroup', 'Subject', 'TeachingAssignment', 'LessonSchedule']),
                $full(['PklJournal', 'MonitoringVisit']),
                $view(['PklPlacement', 'PklAssessment']),
            ),
            'Pembimbing Industri' => array_merge(
                $view(['School']),
                $view(['ExpertiseConcentration', 'PklPlacement']),
                $this->permissionsFor(['PklJournal'], ['ViewAny', 'View', 'Create', 'Update']),
            ),
            'Koordinator BKK' => array_merge(
                $schoolScopeView,
                $view(['Student', 'Teacher', 'ExpertiseConcentration']),
                $full(['JobVacancy', 'JobApplication', 'GraduateTracer']),
            ),
            'Kepala Bengkel' => array_merge(
                $schoolScopeView,
                $view(['Subject', 'LessonSchedule']),
                $full(['Workshop', 'WorkshopTool', 'ToolLoan', 'ConsumableMaterial', 'ConsumableUsage']),
            ),
            'Toolman' => array_merge(
                $schoolScopeView,
                $view(['Subject', 'LessonSchedule']),
                $this->permissionsFor(
                    ['Workshop', 'WorkshopTool', 'ToolLoan', 'ConsumableMaterial', 'ConsumableUsage'],
                    ['ViewAny', 'View', 'Create', 'Update'],
                ),
            ),
            'Bendahara Sekolah' => array_merge(
                $schoolScopeView,
                $view(['Student', 'Teacher']),
                $full(['FeeType', 'StudentBill', 'StudentPayment']),
            ),
            'Siswa' => [],
            'Orang Tua' => [],
            'Alumni' => [],
        ];
    }

    /**
     * @param  array<int, string>  $subjects
     * @param  array<int, string>  $methods
     * @return array<int, string>
     */
    protected function permissionsFor(array $subjects, array $methods): array
    {
        $names = [];

        foreach ($subjects as $subject) {
            foreach ($methods as $method) {
                $names[] = "{$method}:{$subject}";
            }
        }

        return $names;
    }
}

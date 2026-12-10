<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\ExpertiseConcentration;
use App\Models\Industry;
use App\Models\JobVacancy;
use App\Models\Organization;
use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PublicSiteController extends Controller
{
    public function home(): Response
    {
        $schools = School::query()
            ->where('is_active', true)
            ->with('organization')
            ->withCount(['students', 'teachers'])
            ->orderBy('name')
            ->get()
            ->map(fn (School $school): array => $this->schoolCard($school));

        return Inertia::render('public/home', [
            'organization' => $this->primaryOrganization(),
            'schools' => $schools,
            'announcements' => $this->latestAnnouncements(limit: 3),
            'vacancies' => $this->openVacancies(limit: 3),
            'stats' => $this->siteStats(),
        ]);
    }

    public function about(): Response
    {
        $organizations = Organization::query()
            ->where('is_active', true)
            ->with(['schools' => fn ($query) => $query->where('is_active', true)->orderBy('name')])
            ->orderBy('name')
            ->get()
            ->map(fn (Organization $organization): array => [
                'id' => $organization->id,
                'nama' => $organization->name,
                'alamat' => $organization->address,
                'telepon' => $organization->phone,
                'surel' => $organization->email,
                'sekolah' => $organization->schools->map(fn (School $school): array => [
                    'id' => $school->id,
                    'nama' => $school->name,
                    'alamat' => $school->address,
                ])->all(),
            ]);

        return Inertia::render('public/about', [
            'organizations' => $organizations,
            'stats' => $this->siteStats(),
        ]);
    }

    public function school(School $school): Response
    {
        abort_unless($school->is_active, 404);

        $school->load('organization');
        $school->loadCount(['students', 'teachers']);

        $concentrations = ExpertiseConcentration::withoutGlobalScope('school')
            ->where('school_id', $school->id)
            ->with('expertiseProgram.fieldOfExpertise')
            ->orderBy('name')
            ->get()
            ->map(fn (ExpertiseConcentration $concentration): array => [
                'id' => $concentration->id,
                'nama' => $concentration->name,
                'kode' => $concentration->code,
                'deskripsi' => $concentration->description,
                'bidang' => $concentration->expertiseProgram?->fieldOfExpertise?->name,
                'program' => $concentration->expertiseProgram?->name,
            ])
            ->all();

        return Inertia::render('public/school-profile', [
            'school' => [
                'id' => $school->id,
                'nama' => $school->name,
                'npsn' => $school->npsn,
                'alamat' => $school->address,
                'telepon' => $school->phone,
                'surel' => $school->email,
                'logo_url' => $school->getFilamentAvatarUrl(),
                'yayasan' => $school->organization?->name,
                'jumlah_siswa' => $school->students_count,
                'jumlah_gtk' => $school->teachers_count,
                'jumlah_mitra' => Industry::withoutGlobalScope('school')->where('school_id', $school->id)->count(),
            ],
            'concentrations' => $concentrations,
            'announcements' => $this->latestAnnouncements(limit: 5, schoolId: $school->id),
            'vacancies' => $this->openVacancies(limit: 5, schoolId: $school->id),
        ]);
    }

    public function announcements(Request $request): Response
    {
        $schoolId = $request->integer('sekolah') ?: null;

        return Inertia::render('public/announcements', [
            'announcements' => $this->latestAnnouncements(limit: 12, schoolId: $schoolId),
            'schools' => $this->activeSchools(),
            'selectedSchool' => $schoolId,
        ]);
    }

    public function announcement(int $announcement): Response
    {
        $model = Announcement::withoutGlobalScope('school')
            ->with('school')
            ->whereKey($announcement)
            ->where('is_published', true)
            ->where('audience', 'semua')
            ->firstOrFail();

        abort_unless($model->school->is_active, 404);

        return Inertia::render('public/announcement-detail', [
            'announcement' => [
                'id' => $model->id,
                'judul' => $model->title,
                'isi' => $this->plainTextFromHtml($model->body),
                'sekolah' => $model->school?->name,
                'sekolah_id' => $model->school_id,
                'diterbitkan_pada' => $model->published_at?->translatedFormat('d F Y'),
            ],
            'latest' => $this->latestAnnouncements(limit: 4, excludeId: $model->id),
        ]);
    }

    public function vacancies(Request $request): Response
    {
        $schoolId = $request->integer('sekolah') ?: null;

        return Inertia::render('public/vacancies', [
            'vacancies' => $this->openVacancies(limit: 12, schoolId: $schoolId),
            'schools' => $this->activeSchools(),
            'selectedSchool' => $schoolId,
        ]);
    }

    public function vacancy(int $vacancy): Response
    {
        $model = JobVacancy::withoutGlobalScope('school')
            ->with(['industry', 'school'])
            ->whereKey($vacancy)
            ->where('is_published', true)
            ->where(fn ($query) => $query->whereNull('application_deadline')->orWhereDate('application_deadline', '>=', Carbon::today()))
            ->firstOrFail();

        abort_unless($model->school->is_active, 404);

        return Inertia::render('public/vacancy-detail', [
            'vacancy' => [
                'id' => $model->id,
                'judul' => $model->title,
                'perusahaan' => $model->industry?->name,
                'lokasi' => $model->location,
                'jenis' => $model->employment_type,
                'deskripsi' => $model->description,
                'persyaratan' => $model->requirements,
                'batas_lamaran' => $model->application_deadline?->translatedFormat('d F Y'),
                'sekolah' => $model->school?->name,
                'sekolah_id' => $model->school_id,
            ],
            'latest' => $this->openVacancies(limit: 4, excludeId: $model->id),
        ]);
    }

    public function ppdb(): Response
    {
        $schools = School::query()
            ->where('is_active', true)
            ->with('organization')
            ->withCount(['students', 'teachers'])
            ->orderBy('name')
            ->get()
            ->map(fn (School $school): array => $this->schoolCard($school));

        return Inertia::render('public/ppdb', [
            'schools' => $schools,
        ]);
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function primaryOrganization(): ?array
    {
        $organization = Organization::query()
            ->where('is_active', true)
            ->withCount(['schools' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('name')
            ->first();

        if (! $organization) {
            return null;
        }

        return [
            'id' => $organization->id,
            'nama' => $organization->name,
            'alamat' => $organization->address,
            'telepon' => $organization->phone,
            'surel' => $organization->email,
            'jumlah_sekolah' => $organization->schools_count,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function schoolCard(School $school): array
    {
        $concentrationNames = ExpertiseConcentration::withoutGlobalScope('school')
            ->where('school_id', $school->id)
            ->orderBy('name')
            ->pluck('name')
            ->all();

        return [
            'id' => $school->id,
            'nama' => $school->name,
            'npsn' => $school->npsn,
            'alamat' => $school->address,
            'telepon' => $school->phone,
            'surel' => $school->email,
            'logo_url' => $school->getFilamentAvatarUrl(),
            'yayasan' => $school->organization?->name,
            'jumlah_siswa' => $school->students_count,
            'jumlah_gtk' => $school->teachers_count,
            'konsentrasi' => array_values(array_unique($concentrationNames)),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function latestAnnouncements(int $limit, ?int $schoolId = null, ?int $excludeId = null): array
    {
        return Announcement::withoutGlobalScope('school')
            ->with('school')
            ->where('is_published', true)
            ->where('audience', 'semua')
            ->when($schoolId, fn ($query) => $query->where('school_id', $schoolId))
            ->when($excludeId, fn ($query) => $query->whereKeyNot($excludeId))
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get()
            ->filter(fn (Announcement $announcement): bool => (bool) $announcement->school?->is_active)
            ->map(fn (Announcement $announcement): array => [
                'id' => $announcement->id,
                'judul' => $announcement->title,
                'ringkasan' => Str::limit($this->plainTextFromHtml($announcement->body), 180),
                'sekolah' => $announcement->school?->name,
                'diterbitkan_pada' => $announcement->published_at?->translatedFormat('d F Y'),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function openVacancies(int $limit, ?int $schoolId = null, ?int $excludeId = null): array
    {
        return JobVacancy::withoutGlobalScope('school')
            ->with(['industry', 'school'])
            ->where('is_published', true)
            ->where(fn ($query) => $query->whereNull('application_deadline')->orWhereDate('application_deadline', '>=', Carbon::today()))
            ->when($schoolId, fn ($query) => $query->where('school_id', $schoolId))
            ->when($excludeId, fn ($query) => $query->whereKeyNot($excludeId))
            ->orderByRaw('application_deadline IS NULL')
            ->orderBy('application_deadline')
            ->limit($limit)
            ->get()
            ->filter(fn (JobVacancy $vacancy): bool => (bool) $vacancy->school?->is_active)
            ->map(fn (JobVacancy $vacancy): array => [
                'id' => $vacancy->id,
                'judul' => $vacancy->title,
                'perusahaan' => $vacancy->industry?->name,
                'lokasi' => $vacancy->location,
                'jenis' => $vacancy->employment_type,
                'sekolah' => $vacancy->school?->name,
                'batas_lamaran' => $vacancy->application_deadline?->translatedFormat('d F Y'),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function activeSchools(): array
    {
        return School::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (School $school): array => [
                'id' => $school->id,
                'nama' => $school->name,
            ])
            ->all();
    }

    /**
     * @return array<string, int>
     */
    protected function siteStats(): array
    {
        return [
            'sekolah' => School::query()->where('is_active', true)->count(),
            'siswa' => Student::withoutGlobalScope('school')->count(),
            'gtk' => Teacher::withoutGlobalScope('school')->count(),
            'mitra' => Industry::withoutGlobalScope('school')->count(),
            'konsentrasi' => ExpertiseConcentration::withoutGlobalScope('school')->count(),
        ];
    }

    protected function plainTextFromHtml(string $html): string
    {
        $text = preg_replace('/<\/(p|div|li|h[1-6])>/i', "\n\n", $html) ?? $html;
        $text = preg_replace('/<br\s*\/?>/i', "\n", $text) ?? $text;
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');

        return trim(preg_replace("/\n{3,}/", "\n\n", $text) ?? $text);
    }
}

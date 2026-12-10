<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentBill;
use App\Models\StudentGrade;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PortalOrangTuaController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $students = Student::withoutGlobalScope('school')
            ->whereHas('guardians', fn ($query) => $query->where('user_id', $user->getKey()))
            ->with(['school'])
            ->orderBy('name')
            ->get();

        $children = $students->map(function (Student $student): array {
            $latestHistory = $student->classHistories()
                ->with('classGroup')
                ->orderByDesc('academic_year_id')
                ->first();

            $attendances = StudentAttendance::query()
                ->where('student_id', $student->id)
                ->orderByDesc('attendance_date')
                ->limit(30)
                ->get(['attendance_date', 'status']);

            $grades = StudentGrade::query()
                ->where('student_id', $student->id)
                ->with('subject')
                ->orderByDesc('assessed_at')
                ->limit(20)
                ->get()
                ->map(fn (StudentGrade $grade): array => [
                    'mata_pelajaran' => $grade->subject?->name,
                    'jenis' => $grade->type,
                    'nilai' => (float) $grade->score,
                ]);

            $bills = StudentBill::query()
                ->where('student_id', $student->id)
                ->orderByDesc('due_date')
                ->limit(20)
                ->get()
                ->map(fn (StudentBill $bill): array => [
                    'keterangan' => $bill->description,
                    'jumlah' => (float) $bill->amount,
                    'terbayar' => (float) $bill->paid_amount,
                    'sisa' => (float) $bill->remaining_amount,
                    'status' => $bill->status,
                    'jatuh_tempo' => $bill->due_date?->format('Y-m-d'),
                ]);

            return [
                'id' => $student->id,
                'nama' => $student->name,
                'nisn' => $student->nisn,
                'sekolah' => $student->school?->name,
                'rombel' => $latestHistory?->classGroup?->name,
                'presensi' => $attendances->map(fn (StudentAttendance $attendance): array => [
                    'tanggal' => $attendance->attendance_date->format('Y-m-d'),
                    'status' => $attendance->status_label,
                ]),
                'nilai' => $grades,
                'tagihan' => $bills,
            ];
        });

        $announcements = Announcement::withoutGlobalScope('school')
            ->whereIn('school_id', $students->pluck('school_id')->unique())
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->limit(10)
            ->get(['title', 'body', 'published_at'])
            ->map(fn (Announcement $announcement): array => [
                'judul' => $announcement->title,
                'isi' => $announcement->body,
                'diterbitkan_pada' => $announcement->published_at?->format('Y-m-d H:i'),
            ]);

        return Inertia::render('portal-orang-tua', [
            'children' => $children,
            'announcements' => $announcements,
        ]);
    }
}

<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\ClassGroup;
use App\Models\StudentGrade;
use Illuminate\Support\Collection;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;

class EraporExportService
{
    /**
     * @return Collection<int, array{nisn: string|null, nis: string|null, nama_siswa: string, kode_mapel: string, nama_mapel: string, jenis: string, nilai: float}>
     */
    public function collectRows(AcademicYear $academicYear, ?int $semesterId = null, ?ClassGroup $classGroup = null): Collection
    {
        return StudentGrade::query()
            ->where('academic_year_id', $academicYear->id)
            ->when($semesterId !== null, fn ($query) => $query->where('semester_id', $semesterId))
            ->when($classGroup !== null, fn ($query) => $query->where('class_group_id', $classGroup->id))
            ->with(['student', 'subject'])
            ->orderBy('student_id')
            ->orderBy('subject_id')
            ->get()
            ->map(fn (StudentGrade $grade): array => [
                'nisn' => $grade->student->nisn,
                'nis' => $grade->student->nis,
                'nama_siswa' => $grade->student->name,
                'kode_mapel' => $grade->subject->code,
                'nama_mapel' => $grade->subject->name,
                'jenis' => $grade->type,
                'nilai' => (float) $grade->score,
            ]);
    }

    /**
     * @param  Collection<int, array{nisn: string|null, nis: string|null, nama_siswa: string, kode_mapel: string, nama_mapel: string, jenis: string, nilai: float}>  $rows
     */
    public function writeXlsx(Collection $rows, string $filePath): void
    {
        $writer = new XlsxWriter;
        $writer->openToFile($filePath);

        try {
            $writer->addRow(Row::fromValues([
                'NISN',
                'NIS',
                'Nama Siswa',
                'Kode Mata Pelajaran',
                'Nama Mata Pelajaran',
                'Jenis Penilaian',
                'Nilai',
            ]));

            foreach ($rows as $row) {
                $writer->addRow(Row::fromValues(array_values($row)));
            }
        } finally {
            $writer->close();
        }
    }
}

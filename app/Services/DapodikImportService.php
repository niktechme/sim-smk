<?php

namespace App\Services;

use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Carbon;
use InvalidArgumentException;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\ODS\Reader as OdsReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use Throwable;

class DapodikImportService
{
    /**
     * @return array{created: int, updated: int, errors: array<int, array{baris: int, pesan: string}>}
     */
    public function importStudents(School $school, string $filePath): array
    {
        return $this->import(
            $school,
            $filePath,
            config('dapodik.students', []),
            fn (array $row): string => $this->upsertStudent($school, $row),
        );
    }

    /**
     * @return array{created: int, updated: int, errors: array<int, array{baris: int, pesan: string}>}
     */
    public function importTeachers(School $school, string $filePath): array
    {
        return $this->import(
            $school,
            $filePath,
            config('dapodik.teachers', []),
            fn (array $row): string => $this->upsertTeacher($school, $row),
        );
    }

    /**
     * @param  array<string, array<int, string>>  $mapping
     * @param  \Closure(array<string, string|null>): string  $upsert
     * @return array{created: int, updated: int, errors: array<int, array{baris: int, pesan: string}>}
     */
    protected function import(School $school, string $filePath, array $mapping, \Closure $upsert): array
    {
        $report = [
            'created' => 0,
            'updated' => 0,
            'errors' => [],
        ];

        $rows = $this->readRows($filePath);
        $headers = array_shift($rows);

        if ($headers === null) {
            throw new InvalidArgumentException('Berkas kosong atau tidak memiliki baris judul kolom.');
        }

        $columnIndexes = $this->resolveColumns($headers, $mapping);

        if (! isset($columnIndexes['name'])) {
            throw new InvalidArgumentException(
                'Kolom nama tidak ditemukan. Samakan judul kolom berkas atau sesuaikan config/dapodik.php.'
            );
        }

        foreach ($rows as $index => $rawRow) {
            $line = $index + 2;

            if ($this->isEmptyRow($rawRow)) {
                continue;
            }

            $row = [];

            foreach ($columnIndexes as $target => $columnIndex) {
                $row[$target] = $this->cellValue($rawRow[$columnIndex] ?? null);
            }

            try {
                $result = $upsert($row);

                if ($result === 'created') {
                    $report['created']++;
                } elseif ($result === 'updated') {
                    $report['updated']++;
                }
            } catch (Throwable $exception) {
                $report['errors'][] = [
                    'baris' => $line,
                    'pesan' => $exception->getMessage(),
                ];
            }
        }

        return $report;
    }

    /**
     * @return array<int, array<int, mixed>>
     */
    protected function readRows(string $filePath): array
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        $reader = match ($extension) {
            'csv' => new CsvReader,
            'ods' => new OdsReader,
            default => new XlsxReader,
        };

        $reader->open($filePath);

        try {
            $rows = [];

            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $row) {
                    $rows[] = $row->toArray();
                }

                break;
            }

            return $rows;
        } finally {
            $reader->close();
        }
    }

    /**
     * @param  array<int, mixed>  $headers
     * @param  array<string, array<int, string>>  $mapping
     * @return array<string, int>
     */
    protected function resolveColumns(array $headers, array $mapping): array
    {
        $normalizedHeaders = [];

        foreach ($headers as $index => $header) {
            $normalizedHeaders[$this->normalizeHeader((string) ($header ?? ''))] = $index;
        }

        $columns = [];

        foreach ($mapping as $target => $aliases) {
            foreach ($aliases as $alias) {
                $normalized = $this->normalizeHeader($alias);

                if (array_key_exists($normalized, $normalizedHeaders)) {
                    $columns[$target] = $normalizedHeaders[$normalized];
                    break;
                }
            }
        }

        return $columns;
    }

    protected function normalizeHeader(string $header): string
    {
        $normalized = mb_strtolower(trim($header));
        $normalized = preg_replace('/[^a-z0-9]+/', ' ', $normalized) ?? $normalized;

        return trim(preg_replace('/\s+/', ' ', $normalized) ?? $normalized);
    }

    protected function cellValue(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        $stringValue = trim((string) $value);

        return $stringValue === '' ? null : $stringValue;
    }

    /**
     * @param  array<int, mixed>  $row
     */
    protected function isEmptyRow(array $row): bool
    {
        foreach ($row as $value) {
            if ($this->cellValue($value) !== null) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  array<string, string|null>  $row
     */
    protected function upsertStudent(School $school, array $row): string
    {
        $name = $row['name'] ?? null;

        if ($name === null) {
            throw new InvalidArgumentException('Nama siswa wajib diisi.');
        }

        $attributes = $this->studentAttributes($row);

        $student = null;

        if (filled($row['nisn'] ?? null) || filled($row['nis'] ?? null)) {
            $student = Student::query()
                ->where('school_id', $school->getKey())
                ->when(filled($row['nisn'] ?? null), fn ($query) => $query->where('nisn', $row['nisn']))
                ->when(blank($row['nisn'] ?? null), fn ($query) => $query->where('nis', $row['nis']))
                ->first();
        }

        if ($student !== null) {
            $student->fill($attributes)->save();

            return 'updated';
        }

        Student::create([
            ...$attributes,
            'school_id' => $school->getKey(),
            'name' => $name,
        ]);

        return 'created';
    }

    /**
     * @param  array<string, string|null>  $row
     * @return array<string, string|null>
     */
    protected function studentAttributes(array $row): array
    {
        $attributes = [];

        foreach (['nis', 'nisn', 'birth_place', 'address', 'phone', 'email'] as $field) {
            if (array_key_exists($field, $row) && $row[$field] !== null) {
                $attributes[$field] = $row[$field];
            }
        }

        if (array_key_exists('gender', $row) && $row['gender'] !== null) {
            $attributes['gender'] = $this->normalizeGender($row['gender']);
        }

        if (array_key_exists('birth_date', $row) && $row['birth_date'] !== null) {
            $attributes['birth_date'] = $this->normalizeDate($row['birth_date']);
        }

        return $attributes;
    }

    /**
     * @param  array<string, string|null>  $row
     */
    protected function upsertTeacher(School $school, array $row): string
    {
        $name = $row['name'] ?? null;

        if ($name === null) {
            throw new InvalidArgumentException('Nama GTK wajib diisi.');
        }

        $attributes = $this->teacherAttributes($row);

        $teacher = null;

        if (filled($row['employee_number'] ?? null) || filled($row['email'] ?? null)) {
            $teacher = Teacher::query()
                ->where('school_id', $school->getKey())
                ->when(filled($row['employee_number'] ?? null), fn ($query) => $query->where('employee_number', $row['employee_number']))
                ->when(blank($row['employee_number'] ?? null), fn ($query) => $query->where('email', $row['email']))
                ->first();
        }

        if ($teacher !== null) {
            $teacher->fill($attributes)->save();

            return 'updated';
        }

        Teacher::create([
            ...$attributes,
            'school_id' => $school->getKey(),
            'name' => $name,
            'type' => $attributes['type'] ?? 'guru',
        ]);

        return 'created';
    }

    /**
     * @param  array<string, string|null>  $row
     * @return array<string, string|null>
     */
    protected function teacherAttributes(array $row): array
    {
        $attributes = [];

        foreach (['employee_number', 'birth_place', 'address', 'phone', 'email'] as $field) {
            if (array_key_exists($field, $row) && $row[$field] !== null) {
                $attributes[$field] = $row[$field];
            }
        }

        if (array_key_exists('type', $row) && $row['type'] !== null) {
            $type = mb_strtolower($row['type']);

            $attributes['type'] = str_contains($type, 'tendik') || str_contains($type, 'tenaga')
                ? 'tendik'
                : 'guru';
        }

        if (array_key_exists('gender', $row) && $row['gender'] !== null) {
            $attributes['gender'] = $this->normalizeGender($row['gender']);
        }

        if (array_key_exists('birth_date', $row) && $row['birth_date'] !== null) {
            $attributes['birth_date'] = $this->normalizeDate($row['birth_date']);
        }

        return $attributes;
    }

    protected function normalizeGender(string $value): string
    {
        $normalized = mb_strtoupper(trim($value));

        return match (true) {
            in_array($normalized, ['L', 'LAKI-LAKI', 'LAKI LAKI', 'PRIA', 'MALE', 'M'], true) => 'L',
            in_array($normalized, ['P', 'PEREMPUAN', 'WANITA', 'FEMALE', 'F'], true) => 'P',
            default => throw new InvalidArgumentException("Jenis kelamin \"{$value}\" tidak dikenali. Gunakan L atau P."),
        };
    }

    protected function normalizeDate(string $value): string
    {
        $value = trim($value);

        foreach (['d/m/Y', 'd-m-Y', 'Y-m-d', 'd/m/y', 'd-m-y', 'Y/m/d'] as $format) {
            try {
                return Carbon::createFromFormat($format, $value)->format('Y-m-d');
            } catch (Throwable) {
                continue;
            }
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (Throwable) {
            throw new InvalidArgumentException("Tanggal \"{$value}\" tidak valid.");
        }
    }
}

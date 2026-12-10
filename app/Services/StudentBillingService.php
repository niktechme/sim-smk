<?php

namespace App\Services;

use App\Models\ClassGroup;
use App\Models\FeeType;
use App\Models\StudentBill;
use Illuminate\Support\Carbon;

class StudentBillingService
{
    /**
     * Membuat tagihan massal untuk siswa aktif dalam satu rombel.
     *
     * @return array{dibuat: int, dilewati: int}
     */
    public function generateForClassGroup(ClassGroup $classGroup, FeeType $feeType, ?string $dueDate = null): array
    {
        $studentIds = $classGroup->students()
            ->where('students.is_active', true)
            ->pluck('students.id');

        $created = 0;
        $skipped = 0;

        foreach ($studentIds as $studentId) {
            $exists = StudentBill::query()
                ->where('student_id', $studentId)
                ->where('fee_type_id', $feeType->id)
                ->where('academic_year_id', $feeType->academic_year_id)
                ->exists();

            if ($exists) {
                $skipped++;

                continue;
            }

            $student = $classGroup->students()->whereKey($studentId)->firstOrFail();

            StudentBill::create([
                'school_id' => $classGroup->school_id,
                'student_id' => $student->id,
                'fee_type_id' => $feeType->id,
                'academic_year_id' => $feeType->academic_year_id,
                'description' => $feeType->name,
                'amount' => $feeType->amount,
                'paid_amount' => '0.00',
                'due_date' => $dueDate ? Carbon::parse($dueDate)->toDateString() : null,
                'status' => 'belum_lunas',
            ]);

            $created++;
        }

        return [
            'dibuat' => $created,
            'dilewati' => $skipped,
        ];
    }
}

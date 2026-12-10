<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\StudentClassHistoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

/**
 * @property int $id
 * @property int $school_id
 * @property int $student_id
 * @property int $class_group_id
 * @property int $academic_year_id
 * @property Carbon|null $enrolled_on
 * @property string|null $notes
 */
#[Fillable(['school_id', 'student_id', 'class_group_id', 'academic_year_id', 'enrolled_on', 'notes'])]
class StudentClassHistory extends Model
{
    /** @use HasFactory<StudentClassHistoryFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected static function booted(): void
    {
        static::creating(function (StudentClassHistory $history) {
            static::guardAgainstClosedAcademicYear((int) $history->academic_year_id);
        });

        static::updating(function (StudentClassHistory $history) {
            static::guardAgainstClosedAcademicYear((int) $history->getOriginal('academic_year_id'));

            if ($history->isDirty('academic_year_id')) {
                static::guardAgainstClosedAcademicYear((int) $history->academic_year_id);
            }
        });

        static::deleting(function (StudentClassHistory $history) {
            static::guardAgainstClosedAcademicYear((int) $history->academic_year_id);
        });
    }

    protected static function guardAgainstClosedAcademicYear(int $academicYearId): void
    {
        $actor = auth()->user();

        if (! $actor instanceof User || $actor->isSuperAdminPlatform()) {
            return;
        }

        if (AcademicYear::query()->whereKey($academicYearId)->where('is_closed', true)->exists()) {
            throw ValidationException::withMessages([
                'academic_year_id' => 'Tahun ajaran sudah ditutup sehingga riwayat rombel tidak dapat diubah.',
            ]);
        }
    }

    protected function casts(): array
    {
        return [
            'enrolled_on' => 'date',
        ];
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** @return BelongsTo<ClassGroup, $this> */
    public function classGroup(): BelongsTo
    {
        return $this->belongsTo(ClassGroup::class);
    }

    /** @return BelongsTo<AcademicYear, $this> */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\StudentBillFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $student_id
 * @property int|null $fee_type_id
 * @property int $academic_year_id
 * @property string $description
 * @property string $amount
 * @property string $paid_amount
 * @property Carbon|null $due_date
 * @property string $status
 */
#[Fillable(['school_id', 'student_id', 'fee_type_id', 'academic_year_id', 'description', 'amount', 'paid_amount', 'due_date', 'status'])]
class StudentBill extends Model
{
    /** @use HasFactory<StudentBillFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'due_date' => 'date',
        ];
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** @return BelongsTo<FeeType, $this> */
    public function feeType(): BelongsTo
    {
        return $this->belongsTo(FeeType::class);
    }

    /** @return BelongsTo<AcademicYear, $this> */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /** @return HasMany<StudentPayment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(StudentPayment::class);
    }

    public function recalculatePaidAmount(): void
    {
        $paidAmount = (string) $this->payments()->sum('amount');

        $this->forceFill([
            'paid_amount' => $paidAmount,
            'status' => (float) $paidAmount >= (float) $this->amount && (float) $this->amount > 0
                ? 'lunas'
                : 'belum_lunas',
        ])->saveQuietly();
    }

    public function getRemainingAmountAttribute(): string
    {
        return (string) max(0, (float) $this->amount - (float) $this->paid_amount);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status !== 'lunas'
            && $this->due_date !== null
            && $this->due_date->isBefore(now()->toDateString());
    }
}

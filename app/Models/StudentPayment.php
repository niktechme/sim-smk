<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\StudentPaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $student_bill_id
 * @property int|null $recorded_by_user_id
 * @property string $amount
 * @property Carbon|null $paid_at
 * @property string|null $method
 * @property string|null $reference
 * @property string|null $notes
 */
#[Fillable(['school_id', 'student_bill_id', 'recorded_by_user_id', 'amount', 'paid_at', 'method', 'reference', 'notes'])]
class StudentPayment extends Model
{
    /** @use HasFactory<StudentPaymentFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected static function booted(): void
    {
        static::saved(function (StudentPayment $payment) {
            $payment->bill?->recalculatePaidAmount();
        });

        static::deleted(function (StudentPayment $payment) {
            $payment->bill?->recalculatePaidAmount();
        });
    }

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<StudentBill, $this> */
    public function bill(): BelongsTo
    {
        return $this->belongsTo(StudentBill::class, 'student_bill_id');
    }

    /** @return BelongsTo<User, $this> */
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by_user_id');
    }
}

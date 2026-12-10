<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\FeeTypeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property int $academic_year_id
 * @property string $code
 * @property string $name
 * @property string|null $grade_level
 * @property string $amount
 */
#[Fillable(['school_id', 'academic_year_id', 'code', 'name', 'grade_level', 'amount'])]
class FeeType extends Model
{
    /** @use HasFactory<FeeTypeFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<AcademicYear, $this> */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /** @return HasMany<StudentBill, $this> */
    public function bills(): HasMany
    {
        return $this->hasMany(StudentBill::class);
    }
}

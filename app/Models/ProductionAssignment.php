<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\ProductionAssignmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $tefa_order_id
 * @property int $student_id
 * @property int|null $supervisor_teacher_id
 * @property string $task
 * @property Carbon|null $starts_on
 * @property Carbon|null $ends_on
 * @property string $status
 * @property string|null $notes
 */
#[Fillable(['school_id', 'tefa_order_id', 'student_id', 'supervisor_teacher_id', 'task', 'starts_on', 'ends_on', 'status', 'notes'])]
class ProductionAssignment extends Model
{
    /** @use HasFactory<ProductionAssignmentFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    /** @return BelongsTo<TefaOrder, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(TefaOrder::class, 'tefa_order_id');
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** @return BelongsTo<Teacher, $this> */
    public function supervisorTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'supervisor_teacher_id');
    }

    /** @return HasMany<TefaCompetencyAssessment, $this> */
    public function competencyAssessments(): HasMany
    {
        return $this->hasMany(TefaCompetencyAssessment::class);
    }
}

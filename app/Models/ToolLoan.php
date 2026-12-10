<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\ToolLoanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $workshop_tool_id
 * @property string $borrower_type
 * @property int|null $student_id
 * @property int|null $teacher_id
 * @property string|null $borrower_name
 * @property Carbon|null $borrowed_at
 * @property Carbon|null $due_at
 * @property Carbon|null $returned_at
 * @property string|null $condition_on_return
 * @property string $status
 * @property string|null $notes
 */
#[Fillable(['school_id', 'workshop_tool_id', 'borrower_type', 'student_id', 'teacher_id', 'borrower_name', 'borrowed_at', 'due_at', 'returned_at', 'condition_on_return', 'status', 'notes'])]
class ToolLoan extends Model
{
    /** @use HasFactory<ToolLoanFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'datetime',
            'due_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<WorkshopTool, $this> */
    public function tool(): BelongsTo
    {
        return $this->belongsTo(WorkshopTool::class, 'workshop_tool_id');
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** @return BelongsTo<Teacher, $this> */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->returned_at === null
            && $this->due_at !== null
            && $this->due_at->isBefore(now());
    }
}

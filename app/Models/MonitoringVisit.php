<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\MonitoringVisitFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $school_id
 * @property int $pkl_placement_id
 * @property int $teacher_id
 * @property Carbon $visit_date
 * @property string $notes
 * @property string|null $photo_path
 * @property string|null $student_condition
 */
#[Fillable(['school_id', 'pkl_placement_id', 'teacher_id', 'visit_date', 'notes', 'photo_path', 'student_condition'])]
class MonitoringVisit extends Model
{
    /** @use HasFactory<MonitoringVisitFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
        ];
    }

    /** @return BelongsTo<PklPlacement, $this> */
    public function placement(): BelongsTo
    {
        return $this->belongsTo(PklPlacement::class, 'pkl_placement_id');
    }

    /** @return BelongsTo<Teacher, $this> */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
}

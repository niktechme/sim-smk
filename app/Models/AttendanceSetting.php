<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\AttendanceSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $school_id
 * @property string $student_mode
 * @property bool $teacher_location_validation_enabled
 * @property int|null $teacher_location_radius_meters
 * @property string|null $check_in_start
 * @property string|null $check_in_end
 */
#[Fillable(['school_id', 'student_mode', 'teacher_location_validation_enabled', 'teacher_location_radius_meters', 'check_in_start', 'check_in_end'])]
class AttendanceSetting extends Model
{
    /** @use HasFactory<AttendanceSettingFactory> */
    use Auditable, HasFactory;

    protected function casts(): array
    {
        return [
            'teacher_location_validation_enabled' => 'boolean',
            'teacher_location_radius_meters' => 'integer',
        ];
    }

    /** @return BelongsTo<School, $this> */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}

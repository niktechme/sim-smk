<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\StudentGuardianFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $school_id
 * @property int $student_id
 * @property int|null $user_id
 * @property string $name
 * @property string|null $relation
 * @property string|null $phone
 * @property string|null $email
 * @property bool $is_emergency_contact
 */
#[Fillable(['school_id', 'student_id', 'user_id', 'name', 'relation', 'phone', 'email', 'is_emergency_contact'])]
class StudentGuardian extends Model
{
    /** @use HasFactory<StudentGuardianFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'is_emergency_contact' => 'boolean',
        ];
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

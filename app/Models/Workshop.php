<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\WorkshopFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property string $name
 * @property string $type
 * @property string|null $location
 * @property int|null $manager_teacher_id
 * @property string|null $description
 */
#[Fillable(['school_id', 'name', 'type', 'location', 'manager_teacher_id', 'description'])]
class Workshop extends Model
{
    /** @use HasFactory<WorkshopFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    /** @return BelongsTo<Teacher, $this> */
    public function managerTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'manager_teacher_id');
    }

    /** @return HasMany<WorkshopTool, $this> */
    public function tools(): HasMany
    {
        return $this->hasMany(WorkshopTool::class);
    }

    /** @return HasMany<ConsumableMaterial, $this> */
    public function consumableMaterials(): HasMany
    {
        return $this->hasMany(ConsumableMaterial::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'laboratorium' ? 'Laboratorium' : 'Bengkel';
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\StudentAttributeDefinitionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property string $code
 * @property string $name
 * @property string $type
 * @property bool $is_required
 * @property int $sort_order
 */
#[Fillable(['school_id', 'code', 'name', 'type', 'is_required', 'sort_order'])]
class StudentAttributeDefinition extends Model
{
    /** @use HasFactory<StudentAttributeDefinitionFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /** @return HasMany<StudentAttributeValue, $this> */
    public function values(): HasMany
    {
        return $this->hasMany(StudentAttributeValue::class);
    }
}

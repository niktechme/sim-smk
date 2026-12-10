<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use Database\Factories\CocurricularDimensionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $school_id
 * @property string $code
 * @property string $name
 * @property string|null $description
 * @property array<int, string>|null $rubric_levels
 * @property int $sort_order
 */
#[Fillable(['school_id', 'code', 'name', 'description', 'rubric_levels', 'sort_order'])]
class CocurricularDimension extends Model
{
    /** @use HasFactory<CocurricularDimensionFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'rubric_levels' => 'array',
            'sort_order' => 'integer',
        ];
    }

    /** @return HasMany<CocurricularAssessment, $this> */
    public function assessments(): HasMany
    {
        return $this->hasMany(CocurricularAssessment::class);
    }
}

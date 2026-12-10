<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use App\SchoolModuleCode;
use Database\Factories\SchoolModuleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $school_id
 * @property string $module
 * @property bool $is_enabled
 */
#[Fillable(['school_id', 'module', 'is_enabled'])]
class SchoolModule extends Model
{
    /** @use HasFactory<SchoolModuleFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
        ];
    }

    /**
     * @param  Builder<SchoolModule>  $query
     * @return Builder<SchoolModule>
     */
    #[Scope]
    protected function enabled(Builder $query): Builder
    {
        return $query->where('is_enabled', true);
    }

    public function getModuleNameAttribute(): string
    {
        return SchoolModuleCode::tryFrom($this->module)?->label() ?? $this->module;
    }
}

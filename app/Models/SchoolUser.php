<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $user_id
 * @property int $school_id
 * @property string|null $role_name
 */
#[Fillable(['user_id', 'school_id', 'role_name'])]
class SchoolUser extends Pivot
{
    protected $table = 'school_user';

    public $incrementing = false;
}

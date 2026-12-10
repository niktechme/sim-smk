<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\AuditLogger;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $name
 * @property string|null $username
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'username', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasTenants, MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use Auditable, HasFactory, HasRoles, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    protected ?bool $superAdminPlatform = null;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /** @return BelongsToMany<School, $this, SchoolUser, 'pivot'> */
    public function schools(): BelongsToMany
    {
        return $this->belongsToMany(School::class, 'school_user')
            ->using(SchoolUser::class)
            ->withPivot('role_name')
            ->withTimestamps();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasVerifiedEmail();
    }

    /**
     * @return Collection<int, School>
     */
    public function getTenants(Panel $panel): Collection
    {
        if ($this->isSuperAdminPlatform()) {
            return School::query()->orderBy('name')->get();
        }

        return $this->schools()->orderBy('schools.name')->get();
    }

    public function canAccessTenant(Model $tenant): bool
    {
        if (! $tenant instanceof School) {
            return false;
        }

        if ($this->isSuperAdminPlatform()) {
            return true;
        }

        return $this->schools()->where('schools.id', $tenant->getKey())->exists();
    }

    public function isSuperAdminPlatform(): bool
    {
        if ($this->superAdminPlatform !== null) {
            return $this->superAdminPlatform;
        }

        return $this->superAdminPlatform = in_array(
            (int) $this->getKey(),
            static::superAdminPlatformUserIds(),
            true,
        );
    }

    /**
     * @return array<int, int>
     */
    public static function superAdminPlatformUserIds(): array
    {
        $rolesTable = config('permission.table_names.roles', 'roles');
        $modelHasRolesTable = config('permission.table_names.model_has_roles', 'model_has_roles');

        if (! Schema::hasTable($rolesTable) || ! Schema::hasTable($modelHasRolesTable)) {
            return [];
        }

        return DB::table("{$modelHasRolesTable} as model_has_roles")
            ->join("{$rolesTable} as roles", 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_type', Relation::getMorphAlias(self::class))
            ->where('roles.name', 'Super Admin Platform')
            ->distinct()
            ->pluck('model_has_roles.model_id')
            ->map(fn ($id): int => (int) $id)
            ->all();
    }

    public function roleNameForSchool(School $school): ?string
    {
        $roleName = DB::table('school_user')
            ->where('user_id', $this->getKey())
            ->where('school_id', $school->getKey())
            ->value('role_name');

        return is_string($roleName) ? $roleName : null;
    }

    public function syncSchoolRole(School $school, ?string $roleName = null): void
    {
        $role = null;

        if ($roleName !== null && $roleName !== '') {
            $role = Role::query()
                ->where('name', $roleName)
                ->whereNull('team_id')
                ->first();

            if ($role === null) {
                throw new InvalidArgumentException("Peran {$roleName} tidak ditemukan.");
            }
        } else {
            $roleName = null;
        }

        $previousRoleName = $this->roleNameForSchool($school);
        $wasMember = $this->schools()->where('schools.id', $school->getKey())->exists();

        $this->schools()->syncWithoutDetaching([
            $school->getKey() => ['role_name' => $roleName],
        ]);

        $this->syncSpatieRoleForSchool($school, $role);

        app(AuditLogger::class)->record(
            $this,
            'updated',
            [
                'school_id' => $school->getKey(),
                'is_member' => $wasMember,
                'role_name' => $previousRoleName,
            ],
            [
                'school_id' => $school->getKey(),
                'is_member' => true,
                'role_name' => $roleName,
            ],
            $school->getKey(),
        );

        $this->unsetRelation('schools');
    }

    public function detachSchool(School $school): void
    {
        $previousRoleName = $this->roleNameForSchool($school);

        $this->schools()->detach($school->getKey());
        $this->syncSpatieRoleForSchool($school, null);

        app(AuditLogger::class)->record(
            $this,
            'detached',
            [
                'school_id' => $school->getKey(),
                'is_member' => true,
                'role_name' => $previousRoleName,
            ],
            [
                'school_id' => $school->getKey(),
                'is_member' => false,
                'role_name' => null,
            ],
            $school->getKey(),
        );

        $this->unsetRelation('schools');
    }

    public function hasRoleInSchool(School $school, string $roleName): bool
    {
        $previousTeamId = getPermissionsTeamId();

        try {
            setPermissionsTeamId($school->getKey());
            $this->unsetRelation('roles')->unsetRelation('permissions');

            return $this->hasRole($roleName);
        } finally {
            setPermissionsTeamId($previousTeamId);
            $this->unsetRelation('roles')->unsetRelation('permissions');
        }
    }

    protected function syncSpatieRoleForSchool(School $school, ?Role $role): void
    {
        $teamKey = config('permission.column_names.team_foreign_key', 'team_id');
        $previousTeamId = getPermissionsTeamId();

        try {
            setPermissionsTeamId($school->getKey());
            $this->unsetRelation('roles')->unsetRelation('permissions');

            DB::table(config('permission.table_names.model_has_roles', 'model_has_roles'))
                ->where('model_type', $this->getMorphClass())
                ->where('model_id', $this->getKey())
                ->where($teamKey, $school->getKey())
                ->delete();

            if ($role !== null) {
                $this->roles()->syncWithPivotValues(
                    [$role->getKey()],
                    [$teamKey => $school->getKey()],
                );
            }
        } finally {
            setPermissionsTeamId($previousTeamId);
            $this->unsetRelation('roles')->unsetRelation('permissions');
            $this->superAdminPlatform = null;
        }
    }
}

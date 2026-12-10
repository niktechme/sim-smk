<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\SchoolModuleCode;
use Database\Factories\SchoolFactory;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $organization_id
 * @property string $name
 * @property string|null $npsn
 * @property string|null $address
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $logo_path
 * @property string|null $kop_surat
 * @property bool $is_active
 */
#[Fillable(['organization_id', 'name', 'npsn', 'address', 'phone', 'email', 'logo_path', 'kop_surat', 'is_active'])]
class School extends Model implements HasAvatar, HasName
{
    /** @use HasFactory<SchoolFactory> */
    use Auditable, HasFactory;

    protected static function booted(): void
    {
        static::created(function (School $school) {
            foreach (SchoolModuleCode::cases() as $code) {
                SchoolModule::create([
                    'school_id' => $school->id,
                    'module' => $code->value,
                    'is_enabled' => $code->isActiveByDefault(),
                ]);
            }

            $superAdminRolesTable = config('permission.table_names.roles', 'roles');
            $superAdminPivotTable = config('permission.table_names.model_has_roles', 'model_has_roles');

            if (! Schema::hasTable($superAdminPivotTable)) {
                return;
            }

            $superAdminUserIds = DB::table("{$superAdminPivotTable} as model_has_roles")
                ->join("{$superAdminRolesTable} as roles", 'roles.id', '=', 'model_has_roles.role_id')
                ->where('model_has_roles.model_type', (new User)->getMorphClass())
                ->where('roles.name', 'Super Admin Platform')
                ->distinct()
                ->pluck('model_has_roles.model_id');

            foreach (User::query()->whereKey($superAdminUserIds)->get() as $superAdmin) {
                $superAdmin->syncSchoolRole($school, 'Super Admin Platform');
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Organization, $this> */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /** @return BelongsToMany<User, $this, SchoolUser, 'pivot'> */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'school_user')
            ->using(SchoolUser::class)
            ->withPivot('role_name')
            ->withTimestamps();
    }

    /** @return HasMany<SchoolModule, $this> */
    public function schoolModules(): HasMany
    {
        return $this->hasMany(SchoolModule::class);
    }

    /** @return HasMany<AuditLog, $this> */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /** @return HasMany<Student, $this> */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    /** @return HasMany<Teacher, $this> */
    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }

    /** @return HasMany<StudentBill, $this> */
    public function studentBills(): HasMany
    {
        return $this->hasMany(StudentBill::class);
    }

    public function hasModuleEnabled(string $code): bool
    {
        return (bool) $this->schoolModules()
            ->where('module', $code)
            ->value('is_enabled');
    }

    /**
     * @return Collection<int, string>
     */
    public function enabledModuleCodes(): Collection
    {
        return $this->schoolModules()
            ->where('is_enabled', true)
            ->orderBy('module')
            ->pluck('module');
    }

    public function getFilamentName(): string
    {
        return $this->name;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->logo_path ? Storage::disk('public')->url($this->logo_path) : null;
    }
}

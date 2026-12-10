<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    /**
     * Kolom yang tidak pernah dicatat ke log audit.
     *
     * @var array<int, string>
     */
    protected array $excludedAttributes = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'created_at',
        'updated_at',
    ];

    /**
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public function record(Model $auditable, string $event, ?array $oldValues, ?array $newValues, ?int $schoolId = null): void
    {
        if ($auditable instanceof AuditLog) {
            return;
        }

        $request = app()->bound('request') ? request() : null;

        AuditLog::create([
            'school_id' => $schoolId,
            'user_id' => auth()->id(),
            'auditable_type' => $auditable->getMorphClass(),
            'auditable_id' => $auditable->getKey(),
            'event' => $event,
            'old_values' => $oldValues !== null ? $this->filterValues($oldValues) : null,
            'new_values' => $newValues !== null ? $this->filterValues($newValues) : null,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    public function filterValues(array $values): array
    {
        return array_filter(
            $values,
            fn (string $key): bool => ! in_array($key, $this->excludedAttributes, true),
            ARRAY_FILTER_USE_KEY,
        );
    }
}

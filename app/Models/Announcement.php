<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToSchool;
use App\Notifications\PengumumanSekolah;
use Database\Factories\AnnouncementFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;

/**
 * @property int $id
 * @property int $school_id
 * @property string $title
 * @property string $body
 * @property string $audience
 * @property Carbon|null $published_at
 * @property bool $is_published
 */
#[Fillable(['school_id', 'title', 'body', 'audience', 'published_at', 'is_published'])]
class Announcement extends Model
{
    /** @use HasFactory<AnnouncementFactory> */
    use Auditable, BelongsToSchool, HasFactory;

    protected static function booted(): void
    {
        static::saved(function (Announcement $announcement) {
            $announcement->notifyGuardiansWhenPublished();
        });
    }

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    protected function notifyGuardiansWhenPublished(): void
    {
        if (! $this->is_published) {
            return;
        }

        if (! $this->wasRecentlyCreated && ! $this->wasChanged(['is_published', 'published_at'])) {
            return;
        }

        if (! Schema::hasTable('student_guardians') || ! Schema::hasTable('notifications')) {
            return;
        }

        $guardianUserIds = StudentGuardian::query()
            ->where('school_id', $this->school_id)
            ->whereNotNull('user_id')
            ->pluck('user_id')
            ->unique();

        foreach (User::query()->whereKey($guardianUserIds)->get() as $guardianUser) {
            Notification::send($guardianUser, new PengumumanSekolah($this));
        }
    }
}

<?php

namespace App\Notifications;

use App\Models\Announcement;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PengumumanSekolah extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Announcement $announcement,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $schoolName = $this->announcement->school->name;

        return (new MailMessage)
            ->subject("Pengumuman dari {$schoolName}")
            ->greeting("Pengumuman {$schoolName}")
            ->line($this->announcement->title)
            ->line($this->announcement->body);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'pengumuman_id' => $this->announcement->id,
            'school_id' => $this->announcement->school_id,
            'judul' => $this->announcement->title,
            'pesan' => $this->announcement->body,
        ];
    }
}

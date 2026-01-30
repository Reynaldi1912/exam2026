<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Exam;
use App\Models\User;

class ExamViolationNotification extends Notification
{
    use Queueable;

    private $exam;
    private $student;
    private $time;

    /**
     * Create a new notification instance.
     */
    public function __construct(Exam $exam, User $student)
    {
        $this->exam = $exam;
        $this->student = $student;
        $this->time = now();
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Indikasi Kecurangan',
            'message' => "Siswa {$this->student->name} terdeteksi meninggalkan halaman ujian {$this->exam->title}.",
            'exam_id' => $this->exam->id,
            'student_id' => $this->student->id,
            'time' => $this->time->format('H:i:s'),
            'type' => 'tab_switch'
        ];
    }
}

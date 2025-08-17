<?php



namespace App\Notifications;

use App\Models\Leave;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LeaveRequestedNotification extends Notification
{
    use Queueable;

    protected $leave;

    public function __construct(Leave $leave)
    {
        $this->leave = $leave;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // Send email and store in database
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Leave Request Submitted')
                    ->greeting('Hello '.$notifiable->name.',')
                    ->line($this->leave->user->name.' has applied for leave.')
                    ->line('Leave dates: '.$this->leave->start_date.' to '.$this->leave->end_date)
                    ->action('Review Leave', url('/leaves/'.$this->leave->id))
                    ->line('Please review and approve or reject the leave request.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'leave_id' => $this->leave->id,
            'user_id' => $this->leave->user->id,
            'user_name' => $this->leave->user->name,
            'start_date' => $this->leave->start_date,
            'end_date' => $this->leave->end_date,
            'message' => $this->leave->user->name.' has applied for leave.',
        ];
    }
}


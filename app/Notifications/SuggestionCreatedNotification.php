<?php

namespace App\Notifications;

use App\Models\Suggestion;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SuggestionCreatedNotification extends Notification
{
    use Queueable;

    protected $suggestion;

    public function __construct(Suggestion $suggestion)
    {
        $this->suggestion = $suggestion;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Suggestion Submitted')
                    ->greeting('Hello '.$notifiable->name.',')
                    ->line($this->suggestion->user->name.' has submitted a suggestion.')
                    ->action('View Suggestion', url('/suggestions/'.$this->suggestion->id))
                    ->line('Please review the suggestion.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'suggestion_id' => $this->suggestion->id,
            'user_id' => $this->suggestion->user->id,
            'user_name' => $this->suggestion->user->name,
            'message' => $this->suggestion->user->name.' has submitted a suggestion.',
        ];
    }
}

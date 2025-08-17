<?php

namespace App\Events;

use App\Models\Suggestion;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class SuggestionSubmitted implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $suggestion;

    public function __construct(Suggestion $suggestion)
    {
        $this->suggestion = $suggestion;
    }

    public function broadcastOn()
    {
        // Same channel as leave requests
        return new Channel('manager-notifications');
    }

    public function broadcastWith()
    {
        return [
            'type' => 'suggestion',
            'message' => $this->suggestion->user->name . ' submitted a suggestion',
            'suggestion_id' => $this->suggestion->id,
            'content' => $this->suggestion->content
        ];
    }
}

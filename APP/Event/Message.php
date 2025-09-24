<?php

namespace App\Events;

use App\Models\Message as MsgEntity;
use Illuminate\Broadcasting\Channel as BroadcastChannel;
use Illuminate\Broadcasting\InteractsWithSockets as SocketTrait;
use Illuminate\Broadcasting\PresenceChannel as PresenceCh;
use Illuminate\Broadcasting\PrivateChannel as PrivateCh;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast as BroadcastInterface;
use Illuminate\Foundation\Events\Dispatchable as DispatchTrait;
use Illuminate\Queue\SerializesModels as SerializeTrait;

class ChatDispatched implements BroadcastInterface
{
    use DispatchTrait, SocketTrait, SerializeTrait;

    public $payloadData;

    public function __construct($incomingData)
    {
        $this->payloadData = $incomingData;
    }

    public function broadcastOn()
    {
        return new BroadcastChannel('chat-stream');
    }
}

<?php

namespace App\Events;

use App\Models\File;
use App\Models\Group;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class MessageEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $group;
    public $user;
    public $sendUser;

    public function __construct(Group $group , $message , $user ,$sendUser)
    {
        $this->group = $group;
        $this->message = $message;
        $this->user = $user;
        $this->sendUser = $sendUser;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('.user.'.$this->user->id);
    }

    public function broadcastAs()
    {
        return 'action';
    }
    public function broadcastWith()
    {
        $files = File::where('message_id',$this->message->id)->get('path');
        return [
            "type_event" => "NEW_MESSAGE",
            "message" => $this->message->message,
            "message_id" => $this->message->id,
            "files" => $files ?? '',
            "sender_id" => $this->sendUser->id,
            "sender_firstname" => $this->sendUser->firstname,
            "sender_lastname" => $this->sendUser->lastname,
            "sender_image" => $this->sendUser->image ?? "",
            "group_id" => $this->group->id,
            "group_name" => $this->group->name,
        ];
    }
}

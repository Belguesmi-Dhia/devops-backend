<?php

namespace App\Jobs;

use App\Events\MessageEvent;
use App\Models\Group;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class MessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $group;
    private $message;
    private $user;
    /**
     * Create a new job instance.
     */
    public function __construct(Group $group , $message , $user)
    {
        $this->group = $group;
        $this->message = $message;
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $users = Group::find($this->group->id)
            ->users()
            ->wherePivot('status', 'ACTIVATED')
            ->get();
        foreach ($users as $user) {
            broadcast(new MessageEvent($this->group, $this->message, $user, $this->user));
        }
    }
}

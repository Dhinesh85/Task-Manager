<?php
namespace App\Listeners;

use App\Events\TaskAssigned;
use App\Mail\TaskAssignedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendTaskAssignedNotification implements ShouldQueue
{
    public function handle(TaskAssigned $event)
    {
        $assignee = $event->task->assignedTo; 
        if ($assignee && $assignee->email) {
            Mail::to($assignee->email)->queue(new TaskAssignedMail($event->task));
        }
    }
}


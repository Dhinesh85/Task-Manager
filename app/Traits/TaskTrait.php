<?php

namespace App\Traits;

use App\Models\Task;
use App\Events\TaskAssigned;

trait TaskTrait
{
    
    public function saveTask(Task $task = null, array $data)
    {
        if (!$task) {
            $task = new Task();
            $task->created_by = auth()->id();
        }

        $task->title = $data['title'];
        $task->description = $data['description'] ?? null;
        $task->project_id = $data['project_id'] ?? null;
        $task->assigned_to = $data['assigned_to'];
        $task->task_status_id = $data['task_status_id'];
        $task->deadline = $data['deadline'] ?? null;
        $task->is_verified = $data['is_verified'] ?? 0;
        $task->admin_comment = $data['admin_comment'] ?? null;
        $task->manager_id = $data['manager_id'];
        $task->save();


        event(new TaskAssigned($task));

        return $task;
    }

    
    public function changeStatus(Task $task, $statusId)
    {
        $isVerified = ($statusId == 3);
        $task->update([
            'task_status_id' => $statusId,
            'is_verified' => $isVerified
        ]);
    }

    
    public function reassignTask(Task $task, $userId, $comment)
    {
        $task->update([
            'assigned_to' => $userId,
            'admin_comment' => $comment,
            'is_verified' => false
        ]);


        event(new TaskAssigned($task));
    }
}

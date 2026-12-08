<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Jobs\SendTelegramNotification;
use Illuminate\Support\Facades\Log;

class NotifyAssignee
{
    public function handle(TaskCreated $event): void
    {
        $task = $event->task;

        if ($task->assigned_to !== null) {
            Log::info('Task assigned to user', [
                'task_id' => $task->id,
                'title' => $task->title,
                'assigned_to' => $task->assigned_to,
            ]);

            SendTelegramNotification::dispatch(
                "Нове завдання призначено!\n"
                . "Назва: {$task->title}\n"
                . "ID завдання: {$task->id}\n"
                . "Призначено користувачу: {$task->assigned_to}"
            );
        }
    }
}

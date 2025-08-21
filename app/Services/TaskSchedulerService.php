<?php

namespace App\Services;

use App\Models\Task;
use App\Models\TaskChunk;

class TaskSchedulerService
{
    public function dropTaskOntoDay(Task $task, \DateTime $day): TaskChunk
    {
        $dayMinutes = 1440;
        $timeRemainingTask = $task->timeRemaining();
        $timeUsedToday = TaskChunk::whereDate('date', $day)->sum('duration');
        $timeRemainingDay = $dayMinutes - $timeUsedToday;
        $chunkDuration = min(
            $task->maximum_chunk_duration ?? $timeRemainingTask,
            $task->duration,
            $timeRemainingTask,
            $timeRemainingDay
        );
        $chunk = $task->chunks()->create([
            'date' => $day,
            'duration' => $chunkDuration
        ]);
        $task->markDoneIfNeeded();
        return $chunk;
    }
}

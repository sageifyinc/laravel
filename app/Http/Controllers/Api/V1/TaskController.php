<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ApiStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Task\StoreTaskRequest;
use App\Http\Requests\V1\Task\UpdateTaskRequest;
use App\Http\Resources\V1\Task\TaskResource;
use App\Models\Task;
use App\Services\TaskSchedulerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{

    // public function __construct()
    // {
    //     $this->authorizeResource(Task::class);
    // }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Task::with(['category','urgency','importance', 'chunks']);

        if ($request->has('is_done')) {
            if ($request->boolean('is_done')) {
                $query->done();
            } else {
                $query->notDone();
            }
        }

        $tasks = $query->get();

        return TaskResource::collection($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request): TaskResource
    {
        $task = Task::create($request->validated());
        return new TaskResource($task);
    }

    /**
     * Display the specified resource.
     */
     public function show(Task $task): TaskResource
    {
        return new TaskResource($task->load(['category','urgency','importance']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $task->update($request->validated());
        return new TaskResource($task->load(['category','urgency','importance']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): JsonResponse
    {
        $task->delete();
        return response()->json(null, 204);
    }

    public function dropOntoDay(Request $request, Task $task, TaskSchedulerService $scheduler)
    {
        $request->validate([
            'scheduledDate' => ['nullable', 'date'],
            'scheduledTime' => ['nullable']
        ]);

        $day = new \DateTime($request->input('scheduledDate'));

        if($task->is_chunkable) {
            $chunk = $scheduler->dropTaskOntoDay($task, $day);
        }

        $task->scheduled_time = $request->input('scheduledTime');
        $task->scheduled_date = $request->input('scheduledDate');
        $task->is_done = false;
        $task->save();

        return new TaskResource($task);
    }
}

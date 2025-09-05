<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreRequest;
use App\Http\Requests\Task\UpdateRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::query()
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return TaskResource::collection($tasks)->resolve();

    }

    public function store(StoreRequest $request)
    {
        $task = Task::query()->create($request->validated());

        return response()->json([
            'data' => new TaskResource($task)
        ], 201);
    }

    public function show(Task $task)
    {
        return new TaskResource($task);
    }

    public function update(UpdateRequest $request, Task $task)
    {
        $task->update($request->validated());

        return response()->json([
            'data' => new TaskResource($task)
        ]);
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            'message' => 'Задача успешно удалена'
        ], 200);
    }
}

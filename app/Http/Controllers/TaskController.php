<?php
namespace App\Http\Controllers;
use App\Models\Task;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    // просмотр всех задач
    public function index(): JsonResponse
    {
        return response()->json(Task::all());
    }

    // просмотр задачи
    public function show(Task $task): JsonResponse
    {
        return response()->json($task);
    }

    // создание задачи
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = Task::create($request->validated());
        return response()->json($task, 201);
    }

    // обновление задачи
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $task->update($request->validated());
        return response()->json($task);
    }

    // удаление задачи
    public function destroy(Task $task): JsonResponse
    {
        $task->delete();
        return response()->json(null, 204);
    }
}
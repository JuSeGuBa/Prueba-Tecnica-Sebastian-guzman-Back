<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function index(): JsonResponse
    {
        $tasks = Task::with('keywords')->orderByDesc('created_at')->get();
        return response()->json($tasks);
    }

    public function store(TaskRequest $request): JsonResponse
    {
        $data = $request->only('title');
        $task = Task::create($data);

        $keywordIds = $request->input('keyword_ids', []);
        if (!empty($keywordIds)) {
            $task->keywords()->sync($keywordIds);
        }

        $task->load('keywords');

        return response()->json($task, 201);
    }

    public function toggle($id): JsonResponse
    {
        $task = Task::findOrFail($id);
        $task->is_done = !$task->is_done;
        $task->save();

        return response()->json($task->fresh('keywords'));
    }
}

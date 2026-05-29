<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;


class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = Task::with(['creator', 'assignee'])
        ->filter($request->all())
        ->orderByDesc('priority')
        ->orderBy('order')
        ->get();

        return response()->json($tasks);
    }

    public function show($id)
    {
        $tasks = new Task();
        $response = $tasks->findDetailById($id);

        return response()->json($response);
    }

    public function store(Request $request)
    {
        $tasks = new Task();
        $response = $tasks->createTask($request);

        // return response()->json($response);
        return response()->json([
            'message' => '優先度を更新しました',
            $response
        ]);
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->update($request->all());
        return response()->json($task);
    }

    public function destroy($id)
    {
        Task::findOrFail($id)->delete();
        return response()->json(['message' => 'deleted']);
    }
}

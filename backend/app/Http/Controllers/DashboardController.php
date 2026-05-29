<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Project;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $teams = $user->teams()->get();

        $projects = Project::where('user_id', $user->id)->get();
        $tasks = Task::where('assigned_to', $user->id)->get();

        return response()->json([
            'user' => $user,
            'teams' => $teams,
            'projects' => $projects,
            'tasks' => $tasks,
            'stats' => [
                'total' => $tasks->count(),
                'completed' => $tasks->where('status', 3)->count(),
                'pending' => $tasks->where('status', 2)->count(),
                'progress' => $tasks->where('status', 1)->count(),
                'incomplete' => $tasks->where('status', 0)->count(),
            ]
        ]);
    }

    public function reorder(Request $request)
    {
        Task::updatePriorities($request->input('tasks'));

        return response()->json([
            'message' => '優先度を更新しました'
        ]);
    }
}

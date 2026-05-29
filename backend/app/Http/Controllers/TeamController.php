<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Team;

class TeamController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $teams = $user->teams()->get();

        return view('dashboard', [
            'teams' => $teams
        ]);
    }

    public function show($id)
    {
        $team = Team::with(['users', 'projects'])->findOrFail($id);

        return response()->json($team);
    }

    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);

        $team->update([
            'name' => $request->name,
        ]);

        return response()->json([
            'message' => '更新しました',
            'team' => $team
        ]);
    }
}

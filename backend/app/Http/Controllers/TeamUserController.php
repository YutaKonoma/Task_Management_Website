<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Team;
use App\Models\User;

class TeamUserController extends Controller
{
    use AuthorizesRequests;

    public function update(Request $request, Team $team, User $user)
    {
        $this->authorize('update', $team);

        $team->users()->updateExistingPivot(
            $user->id,
            [ 'role' => $request->role ]
        );

        return response()->json([
            'message' => '更新しました'
        ]);
    }

    public function destroy(Team $team, User $user)
    {
        \Log::debug($team);
        \Log::debug(auth::user());
        $this->authorize('update', $team);

        $exists = $team->users()
            ->where('user_id', $user->id)
            ->exists();

        if (!$exists) {
            return response()->json([
                'message' => 'ユーザーが存在しません'
            ], 404);
        }

        $team->users()->detach($user->id);
        return response()->json([
            'message' => '削除しました'
        ]);
    }
}

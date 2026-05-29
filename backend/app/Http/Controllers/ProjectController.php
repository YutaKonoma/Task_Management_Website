<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $loginUser = \Auth::user();

        $project = new Project();
        $response = $project->list();

        return response()->json($response);
    }

    public function store(Request $request)
    {
        $project = new Project();
        $response = $project->create($request);

        return response()->json($response);
    }

    public function show($id)
    {
        $project = new Project();
        $response = $project->show($id);

        return response()->json($response);
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $project->update($request->all());

        return response()->json($response);
    }

    public function destroy($id)
    {
        Project::findOrFail($id)->delete();

        return response()->json(['message' => 'deleted']);
    }
}

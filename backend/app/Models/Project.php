<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Project extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'team_id',
        'user_id',
        'name',
        'description',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
    ];

    protected function serializeDate($date){
        return $date->format('Y-m-d H:i:s');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
        ];
    }

    public function list()
    {
        $result = Project::select('projects.id', 'projects.team_id', 'projects.user_id', 'projects.name', 'projects.description')
        ->get();

        return $result;
    }

    public function show($id)
    {
        $result = Project::select('projects.id', 'projects.team_id', 'projects.user_id', 'projects.name', 'projects.description', 'projects.created_at')
        ->with('user', 'tasks', 'tasks.creator:id,name', 'tasks.assignee:id,name', 'team')
        ->findOrFail($id);

        return $result;
    }

    public function create($request)
    {
        $project = new Project();
        $project->team_id = 1;
        $project->user_id = 1;
        // $project->team_id = $request->team_id;
        // $project->user_id = $request->user_id;
        $project->name = $request->name;
        $project->description = $request->description;
        $project->save();

        return $project;
    }
}

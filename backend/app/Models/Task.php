<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\Notifiable;
use App\Models\User;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'status',
        'priority',
        'assigned_to',
        'created_by',
        'due_date',
        'order',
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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function projects(){
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [];
    }

    public function list($id)
    {
        $result = Task::select('tasks.id', 'tasks.title', 'tasks.description', 'tasks.status', 'tasks.priority', 'tasks.assigned_to', 'tasks.created_by', 'tasks.due_date', 'tasks.order')
        ->where('tasks.project_id', $id, 'creator', 'assignee')
        ->get();

        return $result;
    }

    public function scopeFilter(Builder $query, array $filters)
    {
        \Log::debug($filters);
        $query->when($filters['user_id'] ?? null, function ($q, $userId) {
            $q->where('creator', $userId);
        })

        ->when(isset($filters['priority']), function ($q) use ($filters) {
            $q->where('priority', $filters['priority']);
        })

        ->when(isset($filters['status']), function ($q) use ($filters)  {
            $q->where('status', $filters['status']);
        })

        ->when($filters['due_date'] ?? null, function ($q, $dueDate) {
            $q->whereDate('due_date', $dueDate);
        })

        ->when($filters['keyword'] ?? null, function ($q, $keyword) {

            $q->where(function ($subQuery) use ($keyword) {

                $subQuery
                    ->where('title', 'LIKE', "%{$keyword}%")
                    ->orWhere('description', 'LIKE', "%{$keyword}%");
            });
        });
    }

    public function findDetailById($id)
    {
        $result = Task::select('tasks.id', 'tasks.title', 'tasks.description', 'tasks.status', 'tasks.priority', 'tasks.assigned_to', 'tasks.created_by', 'tasks.due_date', 'tasks.order')
        ->with([ 'creator','assignee','comments.user:id,name'])
        ->findOrFail($id);

        return $result;
    }

    public function createTask($request)
    {
        $task = new Task();
        $task->project_id = 1;
        $task->title = $request->title;
        $task->description = $request->description;
        $task->status = 1;
        $task->priority = $request->priority;
        $task->assigned_to = 1;
        $task->due_date = $request->due_date;
        $task->created_by = 1;
        $task->order = 1;
        $task->save();

        return $task;
    }

    public static function updatePriorities(array $tasks): void
    {
        foreach ($tasks as $task) {
            self::where('id', $task['id'])
                ->update([
                    'priority' => $task['priority']
                ]);
        }
    }

    public static function getOrdered()
    {
        return self::orderBy('priority', 'asc')->get();
    }
}

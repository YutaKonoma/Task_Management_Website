<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Comment extends Model
{
    protected $fillable = [
        'task_id',
        'user_id',
        'content'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public static function createForTask($content)
    {
        // $result = self::create([
        //     'task_id' => 1,
        //     'user_id' => 8,
        //     'content' => $content,
        // ]);
        $comment = new Comment();
        $comment->task_id = 1;
        $comment->user_id = 8;
        $comment->content = $content;
        $comment->save();

        return $comment;
    }
}

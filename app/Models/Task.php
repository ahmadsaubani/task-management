<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date:Y-m-d',
    ];

    protected $hidden = [
        'user_id',
        'created_at',
        'updated_at',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public static function getAllByUser($userId, $status = null, $perPage = 10)
    {
        return self::query()
            ->where('user_id', $userId)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate($perPage);
    }

    public static function getByUser($userId, $taskId)
    {
        $task = self::query()
            ->where('user_id', $userId)
            ->find($taskId);

        if (!$task) {
            throw new \Exception('Task not found.', 404);
        }

        return $task;
    }

    public static function createTask($userId, $title, $description = null, $status = 'pending', $dueDate = null)
    {
        return self::create([
            'user_id' => $userId,
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'due_date' => $dueDate,
        ]);
    }

    public function updateTask($title = null, $description = null, $status = null, $dueDate = null)
    {
        $this->update([
            'title' => $title ?? $this->title,
            'description' => $description ?? $this->description,
            'status' => $status ?? $this->status,
            'due_date' => $dueDate ?? $this->due_date,
        ]);

        return $this->fresh();
    }
}
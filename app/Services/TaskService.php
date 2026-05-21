<?php

namespace App\Services;

use App\Models\Task;

class TaskService
{
    public function getTasks($userId, $status, $perPage)
    {
        return Task::getAllByUser($userId, $status, $perPage);
    }

    public function getTaskById($userId, $taskId)
    {
        return Task::getByUser($userId, $taskId);
    }

    public function createTask($userId, $title, $description, $status, $dueDate)
    {
        return Task::createTask($userId, $title, $description, $status, $dueDate);
    }

    public function updateTask($userId, $taskId, $title, $description, $status, $dueDate)
    {
        return Task::getByUser($userId, $taskId)
            ->updateTask($title, $description, $status, $dueDate);
    }

    public function deleteTask($userId, $taskId) {
        return Task::getByUser($userId, $taskId)->delete();
    }
}
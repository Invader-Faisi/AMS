<?php

namespace App\Repositories;

use App\Interfaces\TaskInterface;
use App\Models\Task;
use App\Models\User;

class TaskRepo implements TaskInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getTasks(): \Illuminate\Database\Eloquent\Collection
    {
        return Task::all();
    }

    public function getUsers(): \Illuminate\Database\Eloquent\Collection
    {
        return User::with('roles')->get();
    }

    public function storeTask(\App\Models\Task $task): bool
    {
        return $task->save();
    }

    public function deleteAssignedTask(\App\Models\Task $task): ?bool
    {
        return $task->delete();
    }

    public function updateAssignedTask(\App\Models\Task $task): bool
    {
        return $task->save();
    }

    public function getUserTasks(?\Illuminate\Contracts\Auth\Authenticatable $user)
    {
        return Task::where('assigned_to', $user->id)->orderBy('created_at', 'desc')->get();
    }

    public function submitUserTask(\App\Models\Task $task)
    {
        return $task->save();
    }
}

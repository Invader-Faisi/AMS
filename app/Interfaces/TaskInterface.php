<?php

namespace App\Interfaces;

interface TaskInterface
{
    //
    public function getTasks();

    public function getUsers();

    public function storeTask(\App\Models\Task $task);

    public function deleteAssignedTask(\App\Models\Task $task);

    public function updateAssignedTask(\App\Models\Task $task);

    public function getUserTasks(?\Illuminate\Contracts\Auth\Authenticatable $user);

    public function submitUserTask(\App\Models\Task $task);
}

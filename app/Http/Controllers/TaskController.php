<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class TaskController extends Controller implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     */
    public TaskService $taskService;
    public function __construct(TaskService $task)
    {
        $this->taskService = $task;
    }

    public static function middleware(): array
    {
        return [

            new Middleware('permission:view tasks', only: ['index']),
            new Middleware('permission:assign tasks', only: ['store']),
            new Middleware('permission:approve tasks', only: ['update']),
            new Middleware('permission:submit tasks', only: ['create', 'edit']),

        ];
    }


    public function index(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        $users = $this->taskService->getUsers();
        $tasks = $this->taskService->getTasks();

        return view('task.index', compact('users', 'tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $response = $this->taskService->getUserTasks();
        $tasks = $response['tasks'];
        $stats = $response['stats'];
        return view('task.create', compact('tasks', 'stats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $result = $this->taskService->saveTask($request);
        if ($result) {
            return redirect()->route('tasks.index')->with('success', $result);
        }
        return redirect()->route('tasks.index')->with('error', 'Not able to create Task');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $response = $this->taskService->submitTask($task);
        if ($response) {
            return redirect()->route('tasks.create')->with('success', 'Task submitted successfully');
        }
        return redirect()->route('tasks.create')->with('error', 'Not able to submit Task');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $response = $this->taskService->updateTask($request, $task);
        if ($response) {
            return redirect()->route('tasks.index')->with('success', $response);
        }
        return redirect()->route('tasks.index')->with('error', 'Not able to update Task');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $result = $this->taskService->deleteTask($task);
        if ($result) {
            return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');
        }
        return redirect()->route('tasks.index')->with('error', 'Not able to delete Task');
    }



}

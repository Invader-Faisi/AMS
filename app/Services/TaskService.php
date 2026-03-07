<?php

namespace App\Services;

use App\Interfaces\TaskInterface;
use App\Models\Task;
use Exception;
use Illuminate\Support\Facades\Auth;
use Twilio\Rest\Client;


class TaskService
{
    /**
     * Create a new class instance.
     */
    public TaskInterface $taskInterface;
    public function __construct(TaskInterface $task)
    {
        $this->taskInterface = $task;
    }

    public function getUsers()
    {
        return $this->taskInterface->getUsers();
    }

    public function getTasks()
    {
        return $this->taskInterface->getTasks();
    }

    public function saveTask(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'assigned_to' => 'required|exists:users,id',
            'status' => 'required|in:pending,submitted,approved,rejected',
            'description' => 'required|string|min:10',
        ]);

        $task = new Task([
            'title' => $validated['title'],
            'assigned_to' => $validated['assigned_to'],
            'assigned_by' => Auth::user()->id,
            'status' => $validated['status'],
            'description' => $validated['description'],
            'feed_back' => null,
        ]);


        $response = $this->taskInterface->storeTask($task);
        if($response){
            $phone = '+923208822590';
            $msg = 'Task has been assigned successfully';
            return $this->sendMessage($phone, $msg);
        }else{
            return $request;
        }
    }

    public function deleteTask(Task $task)
    {
        return $this->taskInterface->deleteAssignedTask($task);
    }

    public function updateTask(\Illuminate\Http\Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'feed_back' => 'nullable|string|min:10',
        ]);

        $task->status = $request['status'];
        $task->feed_back = $request['feed_back'];

        $response = $this->taskInterface->updateAssignedTask($task);
        if($response){
            $phone = '+923208822590';
            $msg = 'Task status has been updated successfully';
            return $this->sendMessage($phone, $msg);
        }else{
            return $request;
        }
    }

    public function getUserTasks()
    {
        $user = auth()->user();
        $tasks = $this->taskInterface->getUserTasks($user);
        $stats = [
            'pending' => $tasks->where('status', 'pending')->count(),
            'submitted' => $tasks->where('status', 'submitted')->count(),
            'approved' => $tasks->where('status', 'approved')->count(),
            'rejected' => $tasks->where('status', 'rejected')->count(),
            'total' => $tasks->count()
        ];

        return [
            'tasks' => $tasks,
            'stats' => $stats
        ];
    }

    public function submitTask(Task $task)
    {
        $task->status = 'submitted';
        return $this->taskInterface->submitUserTask($task);
    }


    public function sendMessage($phone, $msg)
    {
        $twilioSid = config('services.twilio.sid');
        $twilioAuthToken = config('services.twilio.token');
        $twilioWhatsappNumber = 'whatsapp:' . config('services.twilio.whatsapp_number');

        $to = 'whatsapp:' . $phone;

        $client = new Client($twilioSid, $twilioAuthToken);

        try {
            $client->messages->create(
                $to,
                [
                    'from' => $twilioWhatsappNumber,
                    'body' => $msg
                ]
            );

            return "Task assigned / updated and Message sent successfully to : " . $phone;

        } catch (\Exception $e) {
            return "Task created but error sending message: " . $e->getMessage();
        }
    }



}

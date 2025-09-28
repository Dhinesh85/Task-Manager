<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Project;
use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Http\Request;
use App\Traits\TaskTrait;

class TaskController extends Controller
{
    use TaskTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('check.permission:view')->only(['index', 'myTasks']);
        $this->middleware('check.permission:create')->only(['store']);
        $this->middleware('check.permission:update')->only(['updateStatus', 'verify', 'reassign']);
        $this->middleware('check.permission:delete')->only(['destroy']);
    }


    public function index()
    {
        $tasks = Task::with(['project', 'status', 'assignedTo', 'createdBy'])->get();
        $projects = Project::all();
        $users = User::all();
        $statuses = TaskStatus::all();

        return view('menu.tasks', compact('tasks', 'projects', 'users', 'statuses'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'assigned_to' => 'required|exists:users,id',
            'task_status_id' => 'required|exists:task_statuses,id',
            'project_id' => 'required|exists:projects,id',
            'deadline' => 'nullable|date',
            'manager_id' => 'nullable|exists:users,id',
        ]);

        $task = $request->id ? Task::find($request->id) : null;

        $this->saveTask($task, $request->all());

        return redirect()->route('task.index')->with('success', 'Task saved successfully.');
    }


    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'task_status_id' => 'required|exists:task_statuses,id'
        ]);

        $this->changeStatus($task, $request->task_status_id);

        return back()->with('success', 'Status updated successfully.');
    }


    public function reassign(Request $request, Task $task)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'admin_comment' => 'required|string|max:500',
        ]);

        $this->reassignTask($task, $request->assigned_to, $request->admin_comment);

        return back()->with('success', 'Task reassigned successfully.');
    }


    public function destroy($id)
    {
        $project = Task::findOrFail($id);
        $project->delete();
        return redirect()->route('task.index')->with('success', 'Project deleted successfully.');
    }
}

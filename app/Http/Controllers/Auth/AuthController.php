<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }
        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

    public function dashboard()
    {
        $user = Auth::user();       
        $totalUsers = 0;
        $totalProjects = 0;
        $pendingTasks = 0;
        $assignedTasks = 0;
        $teamMembers = 0;
        $myTasks = collect(); 
        if ($user->role_id == 1) { 
            $totalUsers =User::count();
            $totalProjects = Project::count();
            $pendingTasks = Task::where('task_status_id', 1)->count(); 
        } elseif ($user->role_id == 2) { 
            $assignedTasks = Task::where('Manager_id', $user->id)->count();
            $teamMembers = Task::where('Manager_id', $user->id)
                ->distinct('assigned_to')
                ->count('assigned_to');
        } elseif ($user->role_id == 3) { 
            $myTasks = Task::where('assigned_to', $user->id)
                ->with(['project', 'createdBy', 'status'])
                ->get();
        }

        return view('Dashboard', compact(
            'user',
            'totalUsers',
            'totalProjects',
            'pendingTasks',
            'assignedTasks',
            'teamMembers',
            'myTasks'
        ));
    }



    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

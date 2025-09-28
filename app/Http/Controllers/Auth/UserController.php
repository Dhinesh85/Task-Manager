<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        $roles = Role::all();
        
        
       
        return view('menu.user', compact('users', 'roles'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => $request->id ? 'nullable|string|min:6' : 'required|string|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);

        if ($request->id) {

            $user = User::findOrFail($request->id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->role_id = $request->role_id;


            if ($request->filled('password')) {
                $user->password = bcrypt($request->password);
            }

            $user->update();
            $message = "User updated successfully.";
        } else {

            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->role_id = $request->role_id;
            $user->save();
            $message = "User created successfully.";
        }

        return redirect()->route('user.index')->with('success', $message);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }
}

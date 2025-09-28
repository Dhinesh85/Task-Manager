<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{

    public function index()
    {
        $projects = Project::all();
        $users = User::all();
        return view('menu.project', compact('projects', 'users'));
    }
    
  public function store(Request $request)
{
    $projectId = Project::find($request->id); 
    if($projectId){
        $projectId->title = $request->title;
        $projectId->description = $request->description;
        $projectId->update(); 
    } else {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);       
        $project = new Project();
        $project->title = $request->title;
        $project->description = $request->description;
        $project->created_by = Auth::user()->id;
        $project->save();
    }

    return redirect()->route('project.index')->with('success', 'Project saved successfully.');
}


public function destroy($id)
{
    $project = Project::findOrFail($id);
    $project->delete(); 
    return redirect()->route('project.index')->with('success', 'Project deleted successfully.');
}

}

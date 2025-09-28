@extends('layouts.app')

@section('title', 'Project Management')

@section('page-title')
    Welcome, {{ Auth::user()->name }}
@endsection

@section('content')

@if(Auth::user()->role_id == 1)
@if(auth()->user()->role && auth()->user()->role->can_view == 1)

<div x-data="{ 
        open: false, 
        title: '', 
        description: '', 
        id: null, 
        confirmOpen: false, 
        projectId: null }" class="mb-6">

       @if(auth()->user()->role && auth()->user()->role->can_create == 1)
    <button @click="open = true; title=''; description=''; id=null"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-4">
        New Project
    </button>
@endif
   
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow-lg overflow-hidden">
            <thead class="bg-blue-600 text-white uppercase text-sm font-semibold">
                <tr>
                    <th class="py-3 px-6 border-b">ID</th>
                    <th class="py-3 px-6 border-b">Title</th>
                    <th class="py-3 px-6 border-b">Description</th>
                    <th class="py-3 px-6 border-b">Created By</th>
                    <th class="py-3 px-6 border-b">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($projects as $project)
                <tr class="hover:bg-gray-100 transition-colors duration-200">
                    <td class="py-3 px-6 border-b">{{ $project->id }}</td>
                    <td class="py-3 px-6 border-b">{{ $project->title }}</td>
                    <td class="py-3 px-6 border-b">{{ $project->description }}</td>
                    <td class="py-3 px-6 border-b font-medium text-gray-700">{{ $project->user->name }}</td>
                    <td class="py-3 px-6 border-b flex space-x-2">
                       @if(auth()->user()->role && auth()->user()->role->can_update == 1)
                        <button @click="
                            open = true;
                            id = {{ $project->id }};
                            title = '{{ addslashes($project->title) }}';
                            description = '{{ addslashes($project->description) }}';
                        " class="text-blue-600 hover:underline">Edit</button>
                        @endif
                      @if(auth()->user()->role && auth()->user()->role->can_delete == 1)
                        <button @click="confirmOpen = true; projectId = {{ $project->id }}"
                            class="text-red-600 hover:underline">Delete</button>
                            @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

  
    <div x-show="confirmOpen" x-transition x-cloak class="fixed inset-0 flex items-center justify-center z-50">
        <div class="fixed inset-0 bg-black opacity-50" @click="confirmOpen = false"></div>
        <div class="bg-white rounded-lg shadow-lg p-6 z-50 w-96">
            <h2 class="text-lg font-bold mb-4">Confirm Delete</h2>
            <p class="mb-4">Are you sure you want to delete this project?</p>
            
            <div class="flex justify-end space-x-2">
                <button @click="confirmOpen = false" class="px-4 py-2 rounded border">Cancel</button>
                
                <form :action="`/project/${projectId}`" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                </form>
            </div>
        </div>
    </div>

   
    <div x-show="open" x-transition x-cloak class="fixed inset-0 flex items-center justify-center z-50">
        <div class="fixed inset-0 bg-black opacity-50" @click="open = false"></div>
        <div class="bg-white rounded-lg shadow-lg p-6 z-50 w-96">
            <h2 class="text-lg font-bold mb-4" x-text="id ? 'Edit Project' : 'Add New Project'"></h2>

            <form action="{{ route('project.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" :value="id">
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" x-model="title" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" x-model="description" class="w-full border rounded px-3 py-2"></textarea>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="open = false" class="px-4 py-2 rounded border">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@elseif(Auth::user()->role_id == 2)
@if(auth()->user()->role && auth()->user()->role->can_view == 1)
<div x-data="{ 
        open: false, 
        title: '', 
        description: '', 
        id: null, 
        confirmOpen: false, 
        projectId: null }" class="mb-6">

        @if(auth()->user()->role && auth()->user()->role->can_create == 1)
    <button @click="open = true; title=''; description=''; id=null"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-4">
        New Project
    </button>
@endif
   
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow-lg overflow-hidden">
            <thead class="bg-blue-600 text-white uppercase text-sm font-semibold">
                <tr>
                    <th class="py-3 px-6 border-b">ID</th>
                    <th class="py-3 px-6 border-b">Title</th>
                    <th class="py-3 px-6 border-b">Description</th>
                    <th class="py-3 px-6 border-b">Created By</th>
                    <th class="py-3 px-6 border-b">Actions</th>
                </tr>
            </thead>
          <tbody class="bg-white divide-y divide-gray-200">
    @foreach(auth()->user()->managedTasks as $project)
    <tr class="hover:bg-gray-100 transition-colors duration-200">
        <td class="py-3 px-6 border-b">{{ $project->id }}</td>
        <td class="py-3 px-6 border-b">{{ $project->title }}</td>
        <td class="py-3 px-6 border-b">{{ $project->description }}</td>
        <td class="py-3 px-6 border-b font-medium text-gray-700">{{ $project->user?->name ?? 'N/A' }}</td>
        <td class="py-3 px-6 border-b flex space-x-2">
            @if(auth()->user()->role && auth()->user()->role->can_update == 1)
            <button @click="
                open = true;
                id = {{ $project->id }};
                title = '{{ addslashes($project->title) }}';
                description = '{{ addslashes($project->description) }}';
            " class="text-blue-600 hover:underline">Edit</button>
            @endif

            @if(auth()->user()->role && auth()->user()->role->can_delete == 1)
            <button @click="confirmOpen = true; projectId = {{ $project->id }}"
                class="text-red-600 hover:underline">Delete</button>
            @endif
        </td>
    </tr>
    @endforeach
</tbody>

        </table>
    </div>

  
    <div x-show="confirmOpen" x-transition x-cloak class="fixed inset-0 flex items-center justify-center z-50">
        <div class="fixed inset-0 bg-black opacity-50" @click="confirmOpen = false"></div>
        <div class="bg-white rounded-lg shadow-lg p-6 z-50 w-96">
            <h2 class="text-lg font-bold mb-4">Confirm Delete</h2>
            <p class="mb-4">Are you sure you want to delete this project?</p>
            
            <div class="flex justify-end space-x-2">
                <button @click="confirmOpen = false" class="px-4 py-2 rounded border">Cancel</button>
                
                <form :action="`/project/${projectId}`" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                </form>
            </div>
        </div>
    </div>

   
    <div x-show="open" x-transition x-cloak class="fixed inset-0 flex items-center justify-center z-50">
        <div class="fixed inset-0 bg-black opacity-50" @click="open = false"></div>
        <div class="bg-white rounded-lg shadow-lg p-6 z-50 w-96">
            <h2 class="text-lg font-bold mb-4" x-text="id ? 'Edit Project' : 'Add New Project'"></h2>

            <form action="{{ route('project.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" :value="id">
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" x-model="title" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" x-model="description" class="w-full border rounded px-3 py-2"></textarea>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="open = false" class="px-4 py-2 rounded border">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@else
@if(auth()->user()->role && auth()->user()->role->can_view == 1)
<div x-data="{ 
        open: false, 
        title: '', 
        description: '', 
        id: null, 
        confirmOpen: false, 
        projectId: null }" class="mb-6">

        @if(auth()->user()->role && auth()->user()->role->can_create == 1)
    <button @click="open = true; title=''; description=''; id=null"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-4">
        New Project
    </button>
@endif
   
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow-lg overflow-hidden">
            <thead class="bg-blue-600 text-white uppercase text-sm font-semibold">
                <tr>
                    <th class="py-3 px-6 border-b">ID</th>
                    <th class="py-3 px-6 border-b">Title</th>
                    <th class="py-3 px-6 border-b">Description</th>
                    <th class="py-3 px-6 border-b">Created By</th>
                    <th class="py-3 px-6 border-b">Actions</th>
                </tr>
            </thead>
           <tbody class="bg-white divide-y divide-gray-200">
        @foreach(auth()->user()->tasks as $task)
            <tr class="hover:bg-gray-100 transition-colors duration-200">
                <td class="py-3 px-6 border-b">{{ $task->project?->id }}</td>
                <td class="py-3 px-6 border-b">{{ $task->project?->title }}</td>
                <td class="py-3 px-6 border-b">{{ $task->project?->description }}</td>
                <td class="py-3 px-6 border-b font-medium text-gray-700">
                    {{ $task->createdBy?->name }}
                </td>
                <td class="py-3 px-6 border-b flex space-x-2">
                    @if(auth()->user()->role && auth()->user()->role->can_view == 1)
                    <button @click="open = true; id = {{ $task->project?->id }};"
                        class="text-blue-600 hover:underline">Edit</button>
                    @endif
                    @if(auth()->user()->role && auth()->user()->role->can_delete == 1)
                    <button @click="confirmOpen = true; projectId = {{ $task->project?->id }};"
                        class="text-red-600 hover:underline">Delete</button>
                    @endif
                </td>
            </tr>
        @endforeach
            </tbody>

        </table>
    </div>

  
    <div x-show="confirmOpen" x-transition x-cloak class="fixed inset-0 flex items-center justify-center z-50">
        <div class="fixed inset-0 bg-black opacity-50" @click="confirmOpen = false"></div>
        <div class="bg-white rounded-lg shadow-lg p-6 z-50 w-96">
            <h2 class="text-lg font-bold mb-4">Confirm Delete</h2>
            <p class="mb-4">Are you sure you want to delete this project?</p>
            
            <div class="flex justify-end space-x-2">
                <button @click="confirmOpen = false" class="px-4 py-2 rounded border">Cancel</button>
                
                <form :action="`/project/${projectId}`" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                </form>
            </div>
        </div>
    </div>

   
    <div x-show="open" x-transition x-cloak class="fixed inset-0 flex items-center justify-center z-50">
        <div class="fixed inset-0 bg-black opacity-50" @click="open = false"></div>
        <div class="bg-white rounded-lg shadow-lg p-6 z-50 w-96">
            <h2 class="text-lg font-bold mb-4" x-text="id ? 'Edit Project' : 'Add New Project'"></h2>

            <form action="{{ route('project.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" :value="id">
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" x-model="title" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" x-model="description" class="w-full border rounded px-3 py-2"></textarea>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="open = false" class="px-4 py-2 rounded border">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endif

@endsection

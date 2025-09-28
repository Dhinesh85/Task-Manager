@extends('layouts.app')

@section('title', 'Task Management')

@section('page-title')
    Welcome, {{ Auth::user()->name }}
@endsection

@section('content')
<div x-data="taskModal()" class="space-y-6">
    @php
        $userRole = Auth::user()->role_id;
        $canView = auth()->user()->role && auth()->user()->role->can_view == 1;
        $canCreate = auth()->user()->role && auth()->user()->role->can_create == 1;
        $canUpdate = auth()->user()->role && auth()->user()->role->can_update == 1;
        $canDelete = auth()->user()->role && auth()->user()->role->can_delete == 1;
    @endphp

    @if($canCreate)
    <div class="flex justify-between items-center">
        <button 
            @click="openModal()"
            class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            <span>New Task</span>
        </button>
        
        
        <div class="flex space-x-2">
            <select class="border border-gray-300 rounded-lg px-3 py-2" x-model="filterStatus" @change="filterTasks()">
                <option value="">All Status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->id }}">{{ $status->name }}</option>
                @endforeach
            </select>
            
            <select class="border border-gray-300 rounded-lg px-3 py-2" x-model="filterProject" @change="filterTasks()">
                <option value="">All Projects</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->title }}</option>
                @endforeach
            </select>
        </div>
    </div>
    @endif


    <div x-show="open" x-transition class="fixed inset-0 flex items-center justify-center z-50" x-cloak>
        <div class="fixed inset-0 bg-black opacity-50" @click="closeModal()"></div>
        <div class="bg-white rounded-lg shadow-xl p-6 z-50 w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900" x-text="task.id ? 'Edit Task' : 'Add New Task'"></h2>
                <button @click="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <form action="{{ route('task.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="id" x-model="task.id">
                
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Title <sapn class="text-red-500">*</sapn></label>
                        <input type="text" name="title" x-model="task.title" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                               required placeholder="Enter task title">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deadline</label>
                        <input type="date" name="deadline" x-model="task.deadline" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" x-model="task.description" rows="4"
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Enter task description"></textarea>
                </div>

               
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Project <sapn class="text-red-500">*</sapn></label>
                        <select name="project_id" x-model="task.project_id" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select Project</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Assign To <sapn class="text-red-500">*</sapn></label>
                        <select name="assigned_to" x-model="task.assigned_to" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            <option value="">Select User</option>
                            @if($userRole == 1) 
                                @foreach($users->where('role_id', 3) as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} (Employee)</option>
                                @endforeach
                            @elseif($userRole == 2) 
                                @foreach($users->where('role_id', 2) as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} (Manager)</option>
                                @endforeach
                            @else 
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    @if($userRole == 1) 
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Manager <sapn class="text-red-500">*</sapn></label>
                        <select name="manager_id" x-model="task.manager_id" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select Manager</option>
                            @foreach($users->where('role_id', 2) as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status <sapn class="text-red-500">*</sapn></label>
                        <select name="task_status_id" x-model="task.task_status_id" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            <option value="">Select Status</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @if($userRole <= 2) 
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Admin Comment</label>
                    <textarea name="admin_comment" x-model="task.admin_comment" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Add administrative notes or comments"></textarea>
                </div>
                @endif

                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <button type="button" @click="closeModal()" 
                            class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <span x-text="task.id ? 'Update Task' : 'Create Task'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    
    @if($canView)
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Task Info</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assignment</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status & Deadline</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                        @if($canUpdate || $canDelete)
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                        
                        $tasksToShow = collect();
                        if($userRole == 1) {
                            $tasksToShow = $tasks; 
                        } elseif($userRole == 2) {
                            $tasksToShow = Auth::user()->managedTasks ?? collect(); 
                        } else {
                            $tasksToShow = auth()->user()->tasks ?? collect(); 
                        }
                    @endphp

                    @forelse($tasksToShow as $task)
                    <tr class="hover:bg-gray-50 transition-colors duration-150 task-row" 
                        data-status="{{ $task->task_status_id }}" 
                        data-project="{{ $task->project_id ?? '' }}"
                        x-show="shouldShowTask({{ $task->task_status_id }}, {{ $task->project_id ?? 'null' }})"
                        x-transition>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <div class="text-sm font-medium text-gray-900">{{ $task->title }}</div>
                                <div class="text-sm text-gray-500 mt-1">{{ Str::limit($task->description, 60) }}</div>
                                <div class="text-xs text-gray-400 mt-1">ID: {{ $task->id }}</div>
                            </div>
                        </td>
                        
                        <td class="px-6 py-4">
                            <div class="flex flex-col space-y-1">
                                <div class="text-sm">
                                    <span class="text-gray-500">Assigned to:</span>
                                    <span class="font-medium">{{ $task->assignedTo->name ?? 'N/A' }}</span>
                                </div>
                                <div class="text-sm">
                                    <span class="text-gray-500">Created by:</span>
                                    <span class="font-medium">{{ $task->createdBy->name ?? 'N/A' }}</span>
                                </div>
                                @if($task->project)
                                <div class="text-sm">
                                    <span class="text-gray-500">Project:</span>
                                    <span class="font-medium">{{ $task->project->title }}</span>
                                </div>
                                @endif
                            </div>
                        </td>
                        
                        <td class="px-6 py-4">
                            <div class="flex flex-col space-y-2">
                                @if($canUpdate)
                                <form action="{{ route('task.status', $task->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <select name="task_status_id" 
                                            class="text-sm border border-gray-300 rounded px-3 py-1 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                            onchange="this.form.submit()">
                                        @foreach($statuses as $status)
                                            <option value="{{ $status->id }}" 
                                                    {{ $task->task_status_id == $status->id ? 'selected' : '' }}
                                                    class="@if($status->id == 1) text-yellow-600 @elseif($status->id == 2) text-blue-600 @elseif($status->id == 3) text-green-600 @else text-gray-600 @endif">
                                                {{ $status->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                                @else
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                    @if($task->taskStatus->id == 1) bg-yellow-100 text-yellow-800
                                    @elseif($task->taskStatus->id == 2) bg-blue-100 text-blue-800
                                    @elseif($task->taskStatus->id == 3) bg-green-100 text-green-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $task->taskStatus->name ?? 'Unknown' }}
                                </span>
                                @endif
                                
                                <div class="text-sm">
                                    @if($task->deadline)
                                        <div class="flex items-center space-x-1 {{ \Carbon\Carbon::parse($task->deadline)->isPast() ? 'text-red-600 font-semibold' : 'text-gray-600' }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span>{{ \Carbon\Carbon::parse($task->deadline)->format('M d, Y') }}</span>
                                        </div>
                                    @else
                                        <span class="text-gray-400">No deadline</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        
                        <td class="px-6 py-4">
                            <div class="flex flex-col space-y-1">
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-500">Verified:</span>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $task->is_verified ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $task->is_verified ? 'Yes' : 'No' }}
                                    </span>
                                </div>
                                @if($task->admin_comment)
                                <div class="text-sm text-gray-600">
                                    <span class="text-gray-500">Comment:</span>
                                    {{ Str::limit($task->admin_comment, 50) }}
                                </div>
                                @endif
                            </div>
                        </td>
                        
                        @if($canUpdate || $canDelete)
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                @if($canUpdate)
                                <button 
                                    class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                                    @click="openModal({ 
                                        id: {{ $task->id }},
                                        title: @js($task->title),
                                        description: @js($task->description),
                                        project_id: {{ $task->project_id ?? 'null' }},
                                        assigned_to: {{ $task->assigned_to ?? 'null' }},
                                        task_status_id: {{ $task->task_status_id ?? 'null' }},
                                        deadline: @js($task->deadline),
                                        admin_comment: @js($task->admin_comment)
                                    })">
                                    Edit
                                </button>
                                @endif
                                
                                @if($canDelete)
                                <button @click="openDeleteModal({{ $task->id }})" 
                                        class="text-red-600 hover:text-red-800 text-sm font-medium">
                                    Delete
                                </button>
                                @endif
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr x-show="!filterStatus && !filterProject">
                        <td colspan="{{ $canUpdate || $canDelete ? '5' : '4' }}" class="px-6 py-12 text-center">
                            <div class="text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="mt-2 text-sm">No tasks found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                    
                    {{-- Filtered empty state --}}
                    @if($tasksToShow->count() > 0)
                    <tr x-show="(filterStatus || filterProject) && !hasVisibleTasks" x-transition>
                        <td colspan="{{ $canUpdate || $canDelete ? '5' : '4' }}" class="px-6 py-12 text-center">
                            <div class="text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <p class="mt-2 text-sm">No tasks match the current filters</p>
                                <button @click="clearFilters()" class="mt-2 text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Clear filters
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if($canDelete)
    <div x-show="deleteModalOpen" x-transition class="fixed inset-0 flex items-center justify-center z-50" x-cloak>
        <div class="fixed inset-0 bg-black opacity-50" @click="deleteModalOpen = false"></div>
        <div class="bg-white rounded-lg shadow-xl p-6 z-50 w-96">
            <div class="flex items-center space-x-3 mb-4">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900">Delete Task</h3>
            </div>
            <p class="text-sm text-gray-600 mb-6">Are you sure you want to delete this task? This action cannot be undone.</p>
            <div class="flex justify-end space-x-3">
                <button @click="deleteModalOpen = false" 
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    Cancel
                </button>
                <form x-ref="deleteForm" method="POST" :action="`/task/${deleteTaskId}`" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
function taskModal() {
    return {
        open: false,
        deleteModalOpen: false,
        deleteTaskId: null,
        filterStatus: '',
        filterProject: '',
        task: {
            id: null,
            title: '',
            description: '',
            project_id: null,
            assigned_to: null,
            task_status_id: null,
            deadline: '',
            admin_comment: ''
        },
        
        openModal(task = null) {
    if (task) {
       
        this.task = {
            id: task.id || null,
            title: task.title || '',
            description: task.description || '',
            project_id: task.project_id || null,
            assigned_to: task.assigned_to || null,
            manager_id: task.manager_id || null, 
            task_status_id: task.task_status_id || null,
            deadline: task.deadline || '',
            admin_comment: task.admin_comment || ''
        };
    } else {
        
        this.resetForm();
    }
    this.open = true;
},

        
        closeModal() {
            this.open = false;
            this.resetForm();
        },
        
        openDeleteModal(id) {
            this.deleteTaskId = id;
            this.deleteModalOpen = true;
        },
        
        resetForm() {
            this.task = {
                id: null,
                title: '',
                description: '',
                project_id: null,
                assigned_to: null,
                task_status_id: null,
                deadline: '',
                admin_comment: ''
            };
        },
        
        filterTasks() {
           
        },
        
        shouldShowTask(taskStatusId, taskProjectId) {
           
            if (this.filterStatus && this.filterStatus != taskStatusId) {
                return false;
            }
            
          
            if (this.filterProject && this.filterProject != taskProjectId) {
                return false;
            }
            
            return true;
        },
        
        get visibleTasksCount() {
           
            return this.getVisibleTasks().length;
        },
        
        getVisibleTasks() {
       
            return [];
        },
        
        get hasVisibleTasks() {
            
            if (!this.filterStatus && !this.filterProject) {
                return true; 
            }
            
         
            const taskRows = document.querySelectorAll('.task-row');
            for (let row of taskRows) {
                const taskStatus = row.getAttribute('data-status');
                const taskProject = row.getAttribute('data-project');
                
                if (this.shouldShowTask(parseInt(taskStatus), taskProject ? parseInt(taskProject) : null)) {
                    return true;
                }
            }
            return false;
        },
        
        clearFilters() {
            this.filterStatus = '';
            this.filterProject = '';
        }
    }
}


document.addEventListener('DOMContentLoaded', function() {
    
});
</script>

@push('styles')
<style>
    [x-cloak] { display: none !important; }
    
  
    .max-h-[90vh]::-webkit-scrollbar {
        width: 6px;
    }
    
    .max-h-[90vh]::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    
    .max-h-[90vh]::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }
    
    .max-h-[90vh]::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
</style>
@endpush

@endsection
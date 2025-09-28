@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title')
    Welcome, {{ $user->name }}
@endsection

@section('content')
    {{-- Admin Dashboard --}}
    @if($user->role_id == 1)
        <div class="grid grid-cols-3 gap-4">
            <div class="p-4 bg-blue-100 rounded shadow">
                <h2 class="text-lg font-semibold">Total Users</h2>
                <p class="text-2xl font-bold">{{ $totalUsers ?? 0 }}</p>
            </div>
            <div class="p-4 bg-green-100 rounded shadow">
                <h2 class="text-lg font-semibold">Total Projects</h2>
                <p class="text-2xl font-bold">{{ $totalProjects ?? 0 }}</p>
            </div>
            <div class="p-4 bg-yellow-100 rounded shadow">
                <h2 class="text-lg font-semibold">Pending Tasks</h2>
                <p class="text-2xl font-bold">{{ $pendingTasks ?? 0 }}</p>
            </div>
        </div>

    {{-- Manager Dashboard --}}
    @elseif($user->role_id == 2)
        <div class="grid grid-cols-2 gap-4">
            <div class="p-4 bg-purple-100 rounded shadow">
                <h2 class="text-lg font-semibold">Assigned Tasks</h2>
                <p class="text-2xl font-bold">{{ $assignedTasks ?? 0 }}</p>
            </div>
            <div class="p-4 bg-orange-100 rounded shadow">
                <h2 class="text-lg font-semibold">Team Members</h2>
                <p class="text-2xl font-bold">{{ $teamMembers ?? 0 }}</p>
            </div>
        </div>

    {{-- Employee Dashboard --}}
    @elseif($user->role_id == 3)
        <div class="p-4 bg-white rounded shadow mb-4">
            <h2 class="text-xl font-semibold mb-2">Hello, {{ $user->name }}!</h2>
            <p>Here are your assigned tasks and their status.</p>
        </div>

        <div class="overflow-x-auto bg-white rounded shadow p-4">
            <h3 class="text-lg font-semibold mb-4">My Tasks</h3>

            @if($myTasks->isEmpty())
                <p class="text-gray-500">No tasks assigned yet.</p>
            @else
                <table class="min-w-full border rounded-lg">
                    <thead class="bg-blue-600 text-white uppercase text-sm font-semibold">
                        <tr>
                            <th class="py-2 px-4 border-b">ID</th>
                            <th class="py-2 px-4 border-b">Title</th>
                            <th class="py-2 px-4 border-b">Description</th>
                            <th class="py-2 px-4 border-b">Project</th>
                            <th class="py-2 px-4 border-b">Created By</th>
                            <th class="py-2 px-4 border-b">Status</th>
                            <th class="py-2 px-4 border-b">Deadline</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($myTasks as $task)
                        <tr class="hover:bg-gray-100 transition-colors">
                            <td class="py-2 px-4 border-b">{{ $task->id }}</td>
                            <td class="py-2 px-4 border-b">{{ $task->title }}</td>
                            <td class="py-2 px-4 border-b">{{ $task->description }}</td>
                            <td class="py-2 px-4 border-b">{{ $task->project->title ?? 'N/A' }}</td>
                            <td class="py-2 px-4 border-b">{{ $task->createdBy->name ?? 'N/A' }}</td>
                            <td class="py-2 px-4 border-b">{{ $task->status->name ?? 'N/A' }}</td>
                            <td class="py-2 px-4 border-b {{ $task->deadline && \Carbon\Carbon::parse($task->deadline)->isPast() ? 'text-red-600 font-bold' : '' }}" style="color:red">
                                {{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('Y-m-d') : 'N/A' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @endif
@endsection

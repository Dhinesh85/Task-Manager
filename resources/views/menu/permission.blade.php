@extends('layouts.app')

@section('title', 'Role Permissions')
@section('page-title')
    Role Permissions Management
@endsection

@section('content')

@if(session('success'))
    <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('permissions.updateAll') }}" method="POST">
    @csrf
    <div class="overflow-x-auto w-full border rounded-lg shadow-lg">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-blue-600 text-white uppercase text-sm font-semibold">
                <tr>
                    <th class="py-3 px-6 border-b">Role</th>
                    <th class="py-3 px-6 border-b">Can Create</th>
                    <th class="py-3 px-6 border-b">Can View</th>
                    <th class="py-3 px-6 border-b">Can Update</th>
                    <th class="py-3 px-6 border-b">Can Delete</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($roles as $role)
                <tr>
                    <td class="py-3 px-6 border-b">{{ ucfirst($role->name) }}</td>
                    <td class="py-3 px-6 border-b text-center">
                        <input type="checkbox" name="roles[{{ $role->id }}][can_create]" value="1" {{ $role->can_create ? 'checked' : '' }}>
                    </td>
                    <td class="py-3 px-6 border-b text-center">
                        <input type="checkbox" name="roles[{{ $role->id }}][can_view]" value="1" {{ $role->can_view ? 'checked' : '' }}>
                    </td>
                    <td class="py-3 px-6 border-b text-center">
                        <input type="checkbox" name="roles[{{ $role->id }}][can_update]" value="1" {{ $role->can_update ? 'checked' : '' }}>
                    </td>
                    <td class="py-3 px-6 border-b text-center">
                        <input type="checkbox" name="roles[{{ $role->id }}][can_delete]" value="1" {{ $role->can_delete ? 'checked' : '' }}>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Save Changes
        </button>
    </div>
</form>

@endsection

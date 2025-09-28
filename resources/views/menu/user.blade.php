@extends('layouts.app')

@section('title', 'User Management')
@section('page-title')
    Welcome, {{ Auth::user()->name }}
@endsection

@section('content')

@if(Auth::user()->role_id == 1)
@if(auth()->user()->role && auth()->user()->role->can_view == 1)
<div x-data="userManagement()" class="space-y-4">
    <div class="flex items-center space-x-4">
        <label class="font-semibold">Filter by Role:</label>
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-64 p-2.5 text-left flex justify-between items-center">
                <span x-text="getSelectedRolesText()"></span>
                <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <div x-show="open" x-transition @click.away="open = false"
                class="absolute z-10 w-64 mt-1 bg-white border border-gray-300 rounded-lg shadow-lg">
                <div class="p-2 border-b border-gray-200 flex justify-between">
                    <button @click="selectAllRoles()" class="text-xs text-blue-600 hover:text-blue-800">Select All</button>
                    <button @click="clearAllRoles()" class="text-xs text-gray-600 hover:text-gray-800">Clear All</button>
                </div>
                <div class="max-h-60 overflow-y-auto">
                    @foreach ($roles as $role)
                        <label class="flex items-center p-2 hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox" :value="{{ $role->id }}" x-model="selectedRoles"
                                @change="filterTable()"
                                class="mr-3 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="text-sm text-gray-900">{{ $role->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        @if(auth()->user()->role && auth()->user()->role->can_create == 1)
        <button @click="openModal(null)" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            New User
        </button>
        @endif
    </div>

    
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow-lg overflow-hidden" id="usersTable">
            <thead class="bg-blue-600 text-white uppercase text-sm font-semibold">
                <tr>
                    <th class="py-3 px-6 border-b">ID</th>
                    <th class="py-3 px-6 border-b">Name</th>
                    <th class="py-3 px-6 border-b">Email</th>
                    <th class="py-3 px-6 border-b">Role</th>
                    <th class="py-3 px-6 border-b">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($users as $user)
                <tr class="hover:bg-gray-100 transition-colors duration-200" :data-role="{{ $user->role_id }}">
                    <td class="py-3 px-6 border-b">{{ $user->id }}</td>
                    <td class="py-3 px-6 border-b">{{ $user->name }}</td>
                    <td class="py-3 px-6 border-b">{{ $user->email }}</td>
                    <td class="py-3 px-6 border-b font-medium text-gray-700">{{ $user->role->name }}</td>
                    <td class="py-3 px-6 border-b flex space-x-2">
                        @if(auth()->user()->role && auth()->user()->role->can_update == 1)
                        <button @click="openModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}', '{{ $user->role_id }}')"
                            class="text-blue-600 hover:underline">Edit</button>
                            @endif
                            @if(auth()->user()->role && auth()->user()->role->can_delete == 1)
                        <button @click="openDeleteModal({{ $user->id }})" class="text-red-600 hover:underline">Delete</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Add/Edit User Modal -->
    <div x-show="modalOpen" x-transition class="fixed inset-0 flex items-center justify-center z-50">
        <div class="fixed inset-0 bg-black opacity-50" @click="modalOpen = false"></div>
        <div class="bg-white rounded-lg shadow-lg p-6 z-50 w-96">
            <h2 class="text-lg font-bold mb-4" x-text="modalId ? 'Edit User' : 'Add New User'"></h2>
            <form action="{{ route('user.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" :value="modalId">
                <div class="mb-3">
                    <label class="block mb-1">Name</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2" x-model="modalName" required>
                </div>
                <div class="mb-3">
                    <label class="block mb-1">Email</label>
                    <input type="email" name="email" class="w-full border rounded px-3 py-2" x-model="modalEmail" required>
                </div>
                <div class="mb-3">
                    <label class="block mb-1">Password</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2" x-model="modalPassword"
                        :placeholder="modalId ? 'Leave blank to keep password' : ''" :required="!modalId">
                </div>
                <div class="mb-3">
                    <label class="block mb-1">Role</label>
                    <select name="role_id" class="w-full border rounded px-3 py-2" x-model="modalRoleId" required>
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2 rounded border">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
                </div>
            </form>
        </div>
    </div>

  
    <div x-show="deleteModalOpen" x-transition class="fixed inset-0 flex items-center justify-center z-50">
        <div class="fixed inset-0 bg-black opacity-50" @click="deleteModalOpen = false"></div>
        <div class="bg-white rounded-lg shadow-lg p-6 z-50 w-96">
            <h2 class="text-lg font-bold mb-4">Confirm Delete</h2>
            <p class="mb-4">Are you sure you want to delete this user?</p>
            <div class="flex justify-end space-x-2">
                <button @click="deleteModalOpen = false" class="px-4 py-2 rounded border">Cancel</button>
                <form :action="`/user/${deleteUserId}`" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                </form>
            </div>
        </div>
    </div>

</div>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('userManagement', () => ({
        selectedRoles: [],
        roles: @json($roles),
        modalOpen: false,
        modalId: null,
        modalName: '',
        modalEmail: '',
        modalPassword: '',
        modalRoleId: '',
        deleteModalOpen: false,
        deleteUserId: null,

        getSelectedRolesText() {
            if (this.selectedRoles.length === 0) return 'All Roles';
            if (this.selectedRoles.length === this.roles.length) return 'All Roles Selected';
            if (this.selectedRoles.length === 1) return this.roles.find(r => r.id == this.selectedRoles[0]).name;
            return `${this.selectedRoles.length} Roles Selected`;
        },

        selectAllRoles() { this.selectedRoles = this.roles.map(r => r.id.toString()); this.filterTable(); },
        clearAllRoles() { this.selectedRoles = []; this.filterTable(); },

        filterTable() {
            const rows = document.querySelectorAll('#usersTable tbody tr');
            rows.forEach(row => {
                const roleId = row.dataset.role;
                row.style.display = (this.selectedRoles.length === 0 || this.selectedRoles.includes(roleId)) ? '' : 'none';
            });
        },

        openModal(id = null, name = '', email = '', role_id = '') {
            this.modalId = id;
            this.modalName = name;
            this.modalEmail = email;
            this.modalPassword = '';
            this.modalRoleId = role_id;
            this.modalOpen = true;
        },

        openDeleteModal(id) {
            this.deleteUserId = id;
            this.deleteModalOpen = true;
        }
    }))
})
</script>
@endif
@elseif (Auth::user()->role_id == 2)
@if(auth()->user()->role && auth()->user()->role->can_view == 1)
<div x-data="userManagement()" class="space-y-4">
    <div class="flex items-center space-x-4">
        @if(auth()->user()->role && auth()->user()->role->can_create == 1)
        <button @click="openModal(null)" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            New User
        </button>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow-lg overflow-hidden" id="usersTable">
            <thead class="bg-blue-600 text-white uppercase text-sm font-semibold">
                <tr>
                    <th class="py-3 px-6 border-b">ID</th>
                    <th class="py-3 px-6 border-b">Name</th>
                    <th class="py-3 px-6 border-b">Email</th>
                    <th class="py-3 px-6 border-b">Role</th>
                    <th class="py-3 px-6 border-b">Actions</th>
                </tr>
            </thead>
           <tbody class="bg-white divide-y divide-gray-200">
            @foreach(auth()->user()->managedTasks as $task)
                <tr class="hover:bg-gray-100 transition-colors duration-200" :data-role="{{ auth()->user()->role_id }}">
                    <td class="py-3 px-6 border-b">{{ $loop->iteration }}</td>
                    <td class="py-3 px-6 border-b">{{ $task->assignedTo?->name }}</td>
                    <td class="py-3 px-6 border-b">{{ $task->assignedTo?->email }}</td>
                    <td class="py-3 px-6 border-b font-medium text-gray-700">{{ $task->assignedTo?->role?->name  }}</td>
                    <td class="py-3 px-6 border-b flex space-x-2">
                        @if(auth()->user()->role && auth()->user()->role->can_update == 1)
                        <button @click="openModal(
                            {{ $task->assignedTo?->id ?? 'null' }},
                            '{{ addslashes($task->assignedTo?->name ?? '') }}',
                            '{{ $task->assignedTo?->email ?? '' }}',
                            '{{ $task->assignedTo?->role_id ?? 'null' }}'
                        )" class="text-blue-600 hover:underline">Edit</button>
                        @endif
                        @if(auth()->user()->role && auth()->user()->role->can_delete == 1)
                        <button @click="openDeleteModal({{ $task->assignedTo?->id ?? 'null' }})" class="text-red-600 hover:underline">Delete</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div x-show="modalOpen" x-transition class="fixed inset-0 flex items-center justify-center z-50">
        <div class="fixed inset-0 bg-black opacity-50" @click="modalOpen = false"></div>
        <div class="bg-white rounded-lg shadow-lg p-6 z-50 w-96">
            <h2 class="text-lg font-bold mb-4" x-text="modalId ? 'Edit User' : 'Add New User'"></h2>
            <form action="{{ route('user.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" :value="modalId">
                <div class="mb-3">
                    <label class="block mb-1">Name</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2" x-model="modalName" required>
                </div>
                <div class="mb-3">
                    <label class="block mb-1">Email</label>
                    <input type="email" name="email" class="w-full border rounded px-3 py-2" x-model="modalEmail" required>
                </div>
                <div class="mb-3">
                    <label class="block mb-1">Password</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2" x-model="modalPassword"
                        :placeholder="modalId ? 'Leave blank to keep password' : ''" :required="!modalId">
                </div>
                <div class="mb-3">
                    <label class="block mb-1">Role</label>
                    <select name="role_id" class="w-full border rounded px-3 py-2" x-model="modalRoleId" required>
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2 rounded border">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
                </div>
            </form>
        </div>
    </div>

  
    <div x-show="deleteModalOpen" x-transition class="fixed inset-0 flex items-center justify-center z-50">
        <div class="fixed inset-0 bg-black opacity-50" @click="deleteModalOpen = false"></div>
        <div class="bg-white rounded-lg shadow-lg p-6 z-50 w-96">
            <h2 class="text-lg font-bold mb-4">Confirm Delete</h2>
            <p class="mb-4">Are you sure you want to delete this user?</p>
            <div class="flex justify-end space-x-2">
                <button @click="deleteModalOpen = false" class="px-4 py-2 rounded border">Cancel</button>
                <form :action="`/user/${deleteUserId}`" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('userManagement', () => ({
        selectedRoles: [],
        roles: @json($roles),
        modalOpen: false,
        modalId: null,
        modalName: '',
        modalEmail: '',
        modalPassword: '',
        modalRoleId: '',
        deleteModalOpen: false,
        deleteUserId: null,

        getSelectedRolesText() {
            if (this.selectedRoles.length === 0) return 'All Roles';
            if (this.selectedRoles.length === this.roles.length) return 'All Roles Selected';
            if (this.selectedRoles.length === 1) return this.roles.find(r => r.id == this.selectedRoles[0]).name;
            return `${this.selectedRoles.length} Roles Selected`;
        },

        selectAllRoles() { this.selectedRoles = this.roles.map(r => r.id.toString()); this.filterTable(); },
        clearAllRoles() { this.selectedRoles = []; this.filterTable(); },

        filterTable() {
            const rows = document.querySelectorAll('#usersTable tbody tr');
            rows.forEach(row => {
                const roleId = row.dataset.role;
                row.style.display = (this.selectedRoles.length === 0 || this.selectedRoles.includes(roleId)) ? '' : 'none';
            });
        },

        openModal(id = null, name = '', email = '', role_id = '') {
            this.modalId = id;
            this.modalName = name;
            this.modalEmail = email;
            this.modalPassword = '';
            this.modalRoleId = role_id;
            this.modalOpen = true;
        },

        openDeleteModal(id) {
            this.deleteUserId = id;
            this.deleteModalOpen = true;
        }
    }))
})
</script>
@endif
@else
@if(auth()->user()->role && auth()->user()->role->can_view == 1)
<div x-data="userManagement()" class="space-y-4">

    <div class="flex items-center space-x-4">
     
        @if(auth()->user()->role && auth()->user()->role->can_create == 1)
        <button @click="openModal(null)" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            New User
        </button>
        @endif
    </div>

    
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow-lg overflow-hidden" id="usersTable">
            <thead class="bg-blue-600 text-white uppercase text-sm font-semibold">
                <tr>
                    <th class="py-3 px-6 border-b">ID</th>
                    <th class="py-3 px-6 border-b">Name</th>
                    <th class="py-3 px-6 border-b">Email</th>
                    <th class="py-3 px-6 border-b">Role</th>
                    <th class="py-3 px-6 border-b">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
               
                <tr class="hover:bg-gray-100 transition-colors duration-200" :data-role="{{ Auth()->user()->role_id }}">
                    <td class="py-3 px-6 border-b">1</td>
                    <td class="py-3 px-6 border-b">{{ Auth()->user()->name }}</td>
                    <td class="py-3 px-6 border-b">{{ Auth()->user()->email }}</td>
                    <td class="py-3 px-6 border-b font-medium text-gray-700">{{ Auth()->user()->role->name }}</td>
                    <td class="py-3 px-6 border-b flex space-x-2">
                        @if(auth()->user()->role && auth()->user()->role->can_update == 1)
                        <button @click="openModal({{ Auth()->user()->id }}, '{{ addslashes(Auth()->user()->name) }}', '{{ Auth()->user()->email }}', '{{ Auth()->user()->role_id }}')"
                            class="text-blue-600 hover:underline">Edit</button>
                            @endif
                            @if(auth()->user()->role && auth()->user()->role->can_delete == 1)
                        <button @click="openDeleteModal({{ $user->id }})" class="text-red-600 hover:underline">Delete</button>
                        @endif
                    </td>
                </tr>
               
            </tbody>
        </table>
    </div>

    <!-- Add/Edit User Modal -->
    <div x-show="modalOpen" x-transition class="fixed inset-0 flex items-center justify-center z-50">
        <div class="fixed inset-0 bg-black opacity-50" @click="modalOpen = false"></div>
        <div class="bg-white rounded-lg shadow-lg p-6 z-50 w-96">
            <h2 class="text-lg font-bold mb-4" x-text="modalId ? 'Edit User' : 'Add New User'"></h2>
            <form action="{{ route('user.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" :value="modalId">
                <div class="mb-3">
                    <label class="block mb-1">Name</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2" x-model="modalName" required>
                </div>
                <div class="mb-3">
                    <label class="block mb-1">Email</label>
                    <input type="email" name="email" class="w-full border rounded px-3 py-2" x-model="modalEmail" required>
                </div>
                <div class="mb-3">
                    <label class="block mb-1">Password</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2" x-model="modalPassword"
                        :placeholder="modalId ? 'Leave blank to keep password' : ''" :required="!modalId">
                </div>
                <div class="mb-3">
                    <label class="block mb-1">Role</label>
                    <select name="role_id" class="w-full border rounded px-3 py-2" x-model="modalRoleId" required>
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2 rounded border">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
                </div>
            </form>
        </div>
    </div>

  
    <div x-show="deleteModalOpen" x-transition class="fixed inset-0 flex items-center justify-center z-50">
        <div class="fixed inset-0 bg-black opacity-50" @click="deleteModalOpen = false"></div>
        <div class="bg-white rounded-lg shadow-lg p-6 z-50 w-96">
            <h2 class="text-lg font-bold mb-4">Confirm Delete</h2>
            <p class="mb-4">Are you sure you want to delete this user?</p>
            <div class="flex justify-end space-x-2">
                <button @click="deleteModalOpen = false" class="px-4 py-2 rounded border">Cancel</button>
                <form :action="`/user/${deleteUserId}`" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('userManagement', () => ({
        selectedRoles: [],
        roles: @json($roles),
        modalOpen: false,
        modalId: null,
        modalName: '',
        modalEmail: '',
        modalPassword: '',
        modalRoleId: '',
        deleteModalOpen: false,
        deleteUserId: null,

        getSelectedRolesText() {
            if (this.selectedRoles.length === 0) return 'All Roles';
            if (this.selectedRoles.length === this.roles.length) return 'All Roles Selected';
            if (this.selectedRoles.length === 1) return this.roles.find(r => r.id == this.selectedRoles[0]).name;
            return `${this.selectedRoles.length} Roles Selected`;
        },

        selectAllRoles() { this.selectedRoles = this.roles.map(r => r.id.toString()); this.filterTable(); },
        clearAllRoles() { this.selectedRoles = []; this.filterTable(); },

        filterTable() {
            const rows = document.querySelectorAll('#usersTable tbody tr');
            rows.forEach(row => {
                const roleId = row.dataset.role;
                row.style.display = (this.selectedRoles.length === 0 || this.selectedRoles.includes(roleId)) ? '' : 'none';
            });
        },

        openModal(id = null, name = '', email = '', role_id = '') {
            this.modalId = id;
            this.modalName = name;
            this.modalEmail = email;
            this.modalPassword = '';
            this.modalRoleId = role_id;
            this.modalOpen = true;
        },

        openDeleteModal(id) {
            this.deleteUserId = id;
            this.deleteModalOpen = true;
        }
    }))
})
</script>
@endif
@endif

@endsection

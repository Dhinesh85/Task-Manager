<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js - Add this line -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="flex h-screen bg-gray-100">

    <!-- Sidebar -->
    <div class="w-64 bg-gray-800 text-white flex flex-col">
        <div class="p-6 font-bold text-xl border-b border-gray-700">
            {{ config('app.name', 'MyApp') }}
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('dashboard')}}" class="block px-4 py-2 rounded hover:bg-gray-700">Dashboard</a>
         @if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 3)
            <a href="{{ route('user.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Users</a>
            @endif
            @if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 3) 
            <a href="{{ route('project.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Projects</a>
            @endif
            @if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 3)
            <a href="{{ route('task.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Tasks</a>
            @endif
            @if (Auth::user()->role_id == 1)
                <a href="{{ route('permissions.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700">Roles Permissions</a>
            @endif
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="p-4 border-t border-gray-700">
            @csrf
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 py-2 rounded">Logout</button>
        </form>
    </div>

    <!-- Main content -->
    <div class="flex-1 p-6 overflow-auto">
        <h1 class="text-3xl font-bold mb-4">@yield('page-title', 'Dashboard')</h1>
        @yield('content')
    </div>

</body>
</html>
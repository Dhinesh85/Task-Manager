<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <script src="https://cdn.tailwindcss.com"></script>
    </head>
     <body class="h-screen flex">

    <!-- Left Image -->
    <div class="hidden md:flex w-1/2 bg-cover bg-center" style="background-image: url('{{ asset('images/login-image.jpg') }}')">
        <!-- You can add overlay if needed -->
        <div class="bg-black bg-opacity-30 w-full h-full flex items-center justify-center">
            <h1 class="text-white text-4xl font-bold">Welcome Back!</h1>
        </div>
    </div>

    <!-- Right Login Form -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            <h2 class="text-3xl font-bold mb-6">Login</h2>

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" id="email" placeholder="Enter your email" required
                        class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1">Password</label>
                    <input type="password" name="password" id="password" placeholder="Enter your password" required
                        class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700 transition">
                    Login
                </button>
            </form>

            <p class="text-sm text-gray-500 mt-4 text-center">
                &copy; {{ date('Y') }} Your Company. All rights reserved.
            </p>
        </div>
    </div>

</body>
</html>

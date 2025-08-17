<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Office Management System') }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200 min-h-screen flex items-center justify-center">

    <div class="text-center max-w-2xl px-6 py-12 bg-white dark:bg-gray-800 shadow-xl rounded-xl">
        
        <!-- Icon / Logo -->
        <div class="mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-16 w-16 text-indigo-600 dark:text-indigo-400 mx-auto" 
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M17 20h5v-2a4 4 0 00-3-3.87V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v10.13A4 4 0 0017 18v2zm-6 0H2v-2a4 4 0 013-3.87V4a1 1 0 011-1h4a1 1 0 011 1v10.13A4 4 0 005 18v2z" />
            </svg>
        </div>

        <!-- Title -->
        <h1 class="text-3xl font-bold mb-4">
            Office Management System
        </h1>

        <!-- Tagline -->
        <p class="text-gray-600 dark:text-gray-400 mb-8">
            Manage staff, approve leave requests, and handle internal suggestions easily.
        </p>

        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-lg text-lg transition">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg shadow-lg text-lg transition">
                        Log In
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg shadow-lg text-lg transition">
                            Register
                        </a>
                    @endif
                @endauth
            @endif
        </div>

        <!-- Footer -->
        <p class="mt-10 text-sm text-gray-500 dark:text-gray-400">
            &copy; {{ date('Y') }} Office Management System. All rights reserved.
        </p>
    </div>

</body>
</html>


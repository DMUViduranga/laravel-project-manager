<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Task Manager' }}</title>

        {{-- Tailwind CSS CDN --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- Livewire Styles --}}
        @livewireStyles
    </head>
    <body class="bg-gray-50 min-h-screen font-sans text-gray-800">

    {{-- Navbar --}}
    <nav class="bg-indigo-700 shadow-md">
        <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('projects.index') }}" class="text-white text-xl font-bold tracking-wide flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Task Manager
            </a>
        </div>
    </nav>

    {{-- Page Content --}}
    <main class="max-w-5xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    {{-- Livewire Scripts --}}
    @livewireScripts
</body>
</html>

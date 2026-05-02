<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'School Management System'))</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>

<body class="bg-gray-50 font-sans antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white shadow-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold">
                    <i class="fas fa-school mr-2"></i> {{ config('app.name', 'SMS') }}
                </h1>
                <p class="text-gray-400 text-sm mt-2">Tenant: {{ tenant('name') ?? 'Global' }}</p>
            </div>
            <nav class="mt-6">
                <ul>
                    <li class="px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('dashboard') ? 'bg-gray-700' : '' }}">
                        <a href="{{ route('dashboard') }}" class="flex items-center">
                            <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                        </a>
                    </li>
                    <li class="px-6 py-3 hover:bg-gray-700">
                        <a href="#" class="flex items-center">
                            <i class="fas fa-users mr-3"></i> Students
                        </a>
                    </li>
                    <li class="px-6 py-3 hover:bg-gray-700">
                        <a href="#" class="flex items-center">
                            <i class="fas fa-chalkboard-teacher mr-3"></i> Teachers
                        </a>
                    </li>
                    <li class="px-6 py-3 hover:bg-gray-700">
                        <a href="#" class="flex items-center">
                            <i class="fas fa-book mr-3"></i> Academics
                        </a>
                    </li>
                    <li class="px-6 py-3 hover:bg-gray-700">
                        <a href="#" class="flex items-center">
                            <i class="fas fa-clipboard-list mr-3"></i> Exams
                        </a>
                    </li>
                    <li class="px-6 py-3 hover:bg-gray-700">
                        <a href="#" class="flex items-center">
                            <i class="fas fa-cog mr-3"></i> Settings
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="absolute bottom-0 w-64 p-6 border-t border-gray-700">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">{{ auth()->user()->name ?? 'Guest' }}</p>
                        <p class="text-xs text-gray-400">{{ auth()->user()->email ?? '' }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Navbar -->
            <header class="bg-white shadow-sm border-b">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center">
                        <button id="sidebar-toggle" class="text-gray-500 lg:hidden">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h2 class="text-xl font-semibold text-gray-800 ml-4">@yield('page-title', 'Dashboard')</h2>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-bell"></i>
                        </button>
                        <div class="relative">
                            <button class="flex items-center text-gray-700 hover:text-gray-900">
                                <span class="mr-2">{{ auth()->user()->name ?? 'Account' }}</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <!-- Dropdown menu -->
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6 overflow-y-auto">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t py-4 px-6 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </footer>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            document.querySelector('aside').classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>

</html>

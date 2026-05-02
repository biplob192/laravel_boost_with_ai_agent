<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - {{ config('app.name', 'School Management System') }}</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50 font-sans antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white shadow-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold">
                    <i class="fas fa-school mr-2"></i> {{ config('app.name', 'SMS') }}
                </h1>
                <p class="text-gray-400 text-sm mt-2">Tenant: {{ tenant('id') ?? 'Global' }}</p>
                <p class="text-gray-400 text-sm">User: {{ auth()->user()->name }}</p>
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
                        <a href="{{ route('academic.dashboard') }}" class="flex items-center">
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
            <div class="absolute bottom-0 w-64 p-6">
                <form method="POST" action="{{ route('auth.logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center text-gray-300 hover:text-white w-full">
                        <i class="fas fa-sign-out-alt mr-3"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800">Dashboard</h2>
                    <p class="text-gray-600">Welcome to your school management dashboard</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                                <i class="fas fa-users text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Total Students</p>
                                <p class="text-2xl font-bold">0</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                                <i class="fas fa-chalkboard-teacher text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Total Teachers</p>
                                <p class="text-2xl font-bold">0</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                                <i class="fas fa-book text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Active Classes</p>
                                <p class="text-2xl font-bold">0</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                                <i class="fas fa-clipboard-list text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Upcoming Exams</p>
                                <p class="text-2xl font-bold">0</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Recent Activity</h3>
                    <div class="space-y-4">
                        <div class="flex items-center p-3 bg-gray-50 rounded">
                            <div class="p-2 rounded-full bg-blue-100 text-blue-600 mr-3">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div>
                                <p class="font-medium">No recent activity</p>
                                <p class="text-sm text-gray-500">System is ready for data</p>
                            </div>
                            <div class="ml-auto text-sm text-gray-500">Just now</div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>

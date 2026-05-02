@extends('coremodule::layouts.master')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Stat Card 1 -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-users text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Students</p>
                    <p class="text-2xl font-bold">1,245</p>
                </div>
            </div>
        </div>
        <!-- Stat Card 2 -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-chalkboard-teacher text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Teachers</p>
                    <p class="text-2xl font-bold">68</p>
                </div>
            </div>
        </div>
        <!-- Stat Card 3 -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-book text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Active Classes</p>
                    <p class="text-2xl font-bold">24</p>
                </div>
            </div>
        </div>
        <!-- Stat Card 4 -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-calendar-alt text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Upcoming Exams</p>
                    <p class="text-2xl font-bold">5</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Activity -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Recent Activity</h3>
            <ul class="space-y-4">
                <li class="flex items-center">
                    <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                    <div>
                        <p class="text-sm">New student enrolled in Class 10-A</p>
                        <p class="text-xs text-gray-500">2 hours ago</p>
                    </div>
                </li>
                <li class="flex items-center">
                    <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                    <div>
                        <p class="text-sm">Math exam scheduled for tomorrow</p>
                        <p class="text-xs text-gray-500">4 hours ago</p>
                    </div>
                </li>
                <li class="flex items-center">
                    <div class="w-2 h-2 bg-purple-500 rounded-full mr-3"></div>
                    <div>
                        <p class="text-sm">Teacher attendance submitted</p>
                        <p class="text-xs text-gray-500">1 day ago</p>
                    </div>
                </li>
            </ul>
        </div>
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="#" class="bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg p-4 text-center transition">
                    <i class="fas fa-user-plus text-2xl mb-2"></i>
                    <p class="font-medium">Add Student</p>
                </a>
                <a href="#" class="bg-green-50 hover:bg-green-100 text-green-700 rounded-lg p-4 text-center transition">
                    <i class="fas fa-file-invoice text-2xl mb-2"></i>
                    <p class="font-medium">Create Exam</p>
                </a>
                <a href="#" class="bg-purple-50 hover:bg-purple-100 text-purple-700 rounded-lg p-4 text-center transition">
                    <i class="fas fa-chart-bar text-2xl mb-2"></i>
                    <p class="font-medium">View Reports</p>
                </a>
                <a href="#" class="bg-yellow-50 hover:bg-yellow-100 text-yellow-700 rounded-lg p-4 text-center transition">
                    <i class="fas fa-cog text-2xl mb-2"></i>
                    <p class="font-medium">Settings</p>
                </a>
            </div>
        </div>
    </div>
@endsection

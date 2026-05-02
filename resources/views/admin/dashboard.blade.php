@extends('layouts.master_dashboard')

@section('title', 'System Admin Dashboard')

@section('page-title', 'Dashboard Overview')
@section('page-subtitle', 'Welcome back, System Admin! Today is ' . now()->format('F j, Y'))

@section('content')
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-xl mb-8 shadow-lg">
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Welcome back, System Admin!</h2>
                <p class="text-blue-100 mt-1">Here's an overview of your system performance and recent activities.</p>
                <p class="text-blue-100 mt-2 text-sm">
                    <i data-lucide="calendar" class="w-4 h-4 inline mr-1"></i>
                    {{ now()->format('l, F j, Y') }}
                </p>
            </div>
            <a href="{{ route('tenants.create') }}" class="mt-4 md:mt-0 bg-white text-blue-600 px-5 py-2.5 rounded-lg font-semibold hover:bg-blue-50 transition-colors shadow flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i> Add New School
            </a>
        </div>
    </div>

    <!-- Stats Cards (4) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Schools -->
        <div class="stat-card bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
                    <i data-lucide="building-2" class="w-6 h-6"></i>
                </div>
                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">+5%</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium">Total Schools</h3>
            <p class="text-2xl font-bold mt-1">42</p>
            <p class="text-xs text-slate-500 mt-1">Active tenants</p>
        </div>

        <!-- Total Users -->
        <div class="stat-card bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">+12%</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium">Total Users</h3>
            <p class="text-2xl font-bold mt-1">1,842</p>
            <p class="text-xs text-slate-500 mt-1">Across all schools</p>
        </div>

        <!-- Active Students -->
        <div class="stat-card bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center">
                    <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                </div>
                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">+8%</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium">Active Students</h3>
            <p class="text-2xl font-bold mt-1">1,248</p>
            <p class="text-xs text-slate-500 mt-1">Currently enrolled</p>
        </div>

        <!-- Active Teachers -->
        <div class="stat-card bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-violet-50 text-violet-600 rounded-lg flex items-center justify-center">
                    <i data-lucide="user-square-2" class="w-6 h-6"></i>
                </div>
                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">+3%</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium">Active Teachers</h3>
            <p class="text-2xl font-bold mt-1">84</p>
            <p class="text-xs text-slate-500 mt-1">Teaching staff</p>
        </div>
    </div>

    <!-- Quick Actions & System Revenue -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Quick Actions -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <h3 class="font-bold mb-6">Quick Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('tenants.create') }}" class="flex items-center gap-4 p-4 border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                        <i data-lucide="plus-circle" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold">Create New School</h4>
                        <p class="text-sm text-slate-500">Add a new tenant/school</p>
                    </div>
                </a>
                <a href="#" class="flex items-center gap-4 p-4 border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-lg flex items-center justify-center">
                        <i data-lucide="user-plus" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold">Add User</h4>
                        <p class="text-sm text-slate-500">Create new user account</p>
                    </div>
                </a>
                <a href="#" class="flex items-center gap-4 p-4 border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                    <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-lg flex items-center justify-center">
                        <i data-lucide="bar-chart-3" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold">View Reports</h4>
                        <p class="text-sm text-slate-500">Analytics & insights</p>
                    </div>
                </a>
                <a href="#" class="flex items-center gap-4 p-4 border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                    <div class="w-12 h-12 bg-violet-100 text-violet-600 rounded-lg flex items-center justify-center">
                        <i data-lucide="settings" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold">System Settings</h4>
                        <p class="text-sm text-slate-500">Configure system</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- System Revenue Card -->
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 text-white p-6 rounded-xl shadow-lg">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-bold">System Revenue</h3>
                <i data-lucide="dollar-sign" class="w-6 h-6"></i>
            </div>
            <p class="text-3xl font-bold">$45,200</p>
            <p class="text-emerald-100 text-sm mt-1">Monthly recurring revenue</p>
            <div class="mt-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm">Target</span>
                    <span class="text-sm font-semibold">$50,000</span>
                </div>
                <div class="w-full bg-emerald-400/30 h-2 rounded-full">
                    <div class="bg-white h-2 rounded-full" style="width: 90%"></div>
                </div>
            </div>
            <p class="text-xs text-emerald-100 mt-4">+12% growth from last month</p>
            <button class="mt-6 w-full bg-white text-emerald-600 py-2.5 rounded-lg font-semibold hover:bg-emerald-50 transition-colors">
                View Details
            </button>
        </div>
    </div>

    <!-- Recent Activity & School Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Activity -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold">Recent Activity</h3>
                <a href="#" class="text-blue-600 text-sm font-medium hover:underline">View All</a>
            </div>
            <div class="divide-y divide-slate-100">
                <div class="p-4 flex items-center gap-4">
                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                        <i data-lucide="user-plus" class="w-5 h-5"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium">New user registered</p>
                        <p class="text-sm text-slate-500">John Doe joined "Springfield High"</p>
                    </div>
                    <span class="text-xs text-slate-500">2 min ago</span>
                </div>
                <div class="p-4 flex items-center gap-4">
                    <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center">
                        <i data-lucide="building-2" class="w-5 h-5"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium">New school created</p>
                        <p class="text-sm text-slate-500">"Lincoln Elementary" added</p>
                    </div>
                    <span class="text-xs text-slate-500">1 hour ago</span>
                </div>
                <div class="p-4 flex items-center gap-4">
                    <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center">
                        <i data-lucide="credit-card" class="w-5 h-5"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium">Subscription renewed</p>
                        <p class="text-sm text-slate-500">"Westwood Academy" annual plan</p>
                    </div>
                    <span class="text-xs text-slate-500">3 hours ago</span>
                </div>
                <div class="p-4 flex items-center gap-4">
                    <div class="w-10 h-10 bg-violet-100 text-violet-600 rounded-full flex items-center justify-center">
                        <i data-lucide="shield" class="w-5 h-5"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium">Permissions updated</p>
                        <p class="text-sm text-slate-500">Role "School Admin" modified</p>
                    </div>
                    <span class="text-xs text-slate-500">5 hours ago</span>
                </div>
            </div>
        </div>

        <!-- School Distribution -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <h3 class="font-bold mb-6">School Distribution</h3>
            <div class="h-64">
                <canvas id="schoolDistributionChart"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-4 mt-6">
                <div class="text-center p-3 bg-slate-50 rounded-lg">
                    <p class="text-2xl font-bold">24</p>
                    <p class="text-sm text-slate-500">Public Schools</p>
                </div>
                <div class="text-center p-3 bg-slate-50 rounded-lg">
                    <p class="text-2xl font-bold">18</p>
                    <p class="text-sm text-slate-500">Private Schools</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // School Distribution Chart
            const distributionCanvas = document.getElementById('schoolDistributionChart');
            if (distributionCanvas) {
                const ctx = distributionCanvas.getContext('2d');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Public Schools', 'Private Schools', 'International', 'Charter'],
                        datasets: [{
                            data: [24, 18, 8, 12],
                            backgroundColor: [
                                '#3b82f6', // blue
                                '#10b981', // emerald
                                '#f59e0b', // amber
                                '#8b5cf6' // violet
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 12,
                                    color: '#64748b'
                                }
                            }
                        },
                        cutout: '70%'
                    }
                });
            }
        });
    </script>
@endsection

@extends('layouts.master_dashboard')

@section('title', 'Tenant Management')

@section('page-title', 'Tenant Management')
@section('page-subtitle', 'Manage all school tenants and their details')

@section('page-title-right-content')
    <a href="{{ route('tenants.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add New Tenant
    </a>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- Statistic Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Tenants -->
            <div class="stat-card bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
                        <i data-lucide="building-2" class="w-6 h-6"></i>
                    </div>
                    <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">+{{ $tenantDetails->count() > 0 ? round(($tenantDetails->count() / max($tenantDetails->count(), 1)) * 100) : 0 }}%</span>
                </div>
                <h3 class="text-slate-500 text-sm font-medium">Total Tenants</h3>
                <p class="text-2xl font-bold mt-1">{{ $tenantDetails->total() }}</p>
                <p class="text-xs text-slate-500 mt-1">All registered schools</p>
            </div>

            <!-- Active Tenants -->
            <div class="stat-card bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center">
                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                    </div>
                    <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">Active</span>
                </div>
                <h3 class="text-slate-500 text-sm font-medium">Active Tenants</h3>
                <p class="text-2xl font-bold mt-1">{{ $tenantDetails->where('status', 'active')->count() }}</p>
                <p class="text-xs text-slate-500 mt-1">Currently operational</p>
            </div>

            <!-- Inactive Tenants -->
            <div class="stat-card bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center">
                        <i data-lucide="pause-circle" class="w-6 h-6"></i>
                    </div>
                    <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2 py-1 rounded-full">Inactive</span>
                </div>
                <h3 class="text-slate-500 text-sm font-medium">Inactive Tenants</h3>
                <p class="text-2xl font-bold mt-1">{{ $tenantDetails->where('status', 'inactive')->count() }}</p>
                <p class="text-xs text-slate-500 mt-1">Temporarily disabled</p>
            </div>

            <!-- Suspended Tenants -->
            <div class="stat-card bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-red-50 text-red-600 rounded-lg flex items-center justify-center">
                        <i data-lucide="alert-circle" class="w-6 h-6"></i>
                    </div>
                    <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-1 rounded-full">Suspended</span>
                </div>
                <h3 class="text-slate-500 text-sm font-medium">Suspended Tenants</h3>
                <p class="text-2xl font-bold mt-1">{{ $tenantDetails->where('status', 'suspended')->count() }}</p>
                <p class="text-xs text-slate-500 mt-1">Access revoked</p>
            </div>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Table Container -->
        {{-- <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden"> --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-visible">
            <!-- Table Header with Search and Filters -->
            <div class="p-4 border-b border-slate-100">
                <div class="flex flex-col justify-between md:flex-row items-stretch md:items-center gap-3">
                    <!-- Search Bar - Full width on mobile, auto on desktop -->
                    <div class="w-full md:flex-1 md:max-w-md">
                        <form method="GET" action="{{ route('tenants.index') }}" class="relative">
                            @foreach (request()->except('search', 'page') as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach
                            <div class="relative">
                                <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tenants by ID, name, email..." class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                @if (request('search'))
                                    <a href="{{ route('tenants.index', request()->except('search', 'page')) }}" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                        <i data-lucide="x" class="w-4 h-4"></i>
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    <!-- Per Page Select and Advanced Filter - 50-50 on mobile, auto on desktop -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full md:w-auto">
                        <!-- Per Page Select -->
                        <div class="flex items-center items-center justify-center gap-2 bg-white border border-slate-200 rounded-lg px-3 py-1.5">
                            <span class="text-sm text-slate-500 whitespace-nowrap">Show:</span>
                            <form method="GET" action="{{ route('tenants.index') }}" class="inline" id="per-page-form">
                                @foreach (request()->except('per_page', 'page') as $key => $value)
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endforeach
                                <select name="per_page" class="text-sm border-0 bg-transparent focus:ring-0 focus:outline-none" onchange="this.form.submit()">
                                    <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5</option>
                                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                                </select>
                            </form>
                            <span class="text-sm text-slate-500 whitespace-nowrap">per page</span>
                        </div>

                        <!-- Advanced Filter Button -->
                        <button id="advanced-filter-toggle" class="inline-flex items-center justify-center gap-2 px-4 py-2 border border-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-50 transition-colors text-sm whitespace-nowrap">
                            <i data-lucide="filter" class="w-4 h-4"></i>
                            Advanced Filter
                        </button>
                    </div>
                </div>
            </div>

            {{-- <div class="overflow-x-auto scrollbar-thin"> --}}
            <div class="overflow-x-auto">
                {{-- <div class="relative z-50"> --}}
                <table class="w-full text-left text-sm min-w-full">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Tenant ID</th>
                            <th class="px-6 py-3 font-semibold">School Name</th>
                            <th class="px-6 py-3 font-semibold">Email</th>
                            <th class="px-6 py-3 font-semibold">Phone</th>
                            <th class="px-6 py-3 font-semibold">Status</th>
                            <th class="px-6 py-3 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($tenantDetails as $tenant)
                            <tr class="hover:bg-slate-50 relative">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-800">{{ $tenant->tenant_id }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-800">{{ $tenant->school_name }}</div>
                                    @if ($tenant->domain)
                                        <div class="text-xs text-slate-500 mt-1">{{ $tenant->domain }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if ($tenant->email)
                                        <a href="mailto:{{ $tenant->email }}" class="text-blue-600 hover:text-blue-800">{{ $tenant->email }}</a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if ($tenant->phone)
                                        <span class="text-slate-700">{{ $tenant->phone }}</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'active' => 'bg-emerald-100 text-emerald-800',
                                            'inactive' => 'bg-slate-100 text-slate-800',
                                            'suspended' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColors[$tenant->status] ?? 'bg-slate-100 text-slate-800' }}">
                                        {{ ucfirst($tenant->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right overflow-visible">
                                    <div class="relative inline-block text-left" x-data="{ open: false }">
                                        <button @click="open = !open; $dispatch('close-other-dropdowns', { except: 'dropdown-{{ $tenant->id }}' })" @click.away="open = false" class="p-2 hover:bg-slate-100 rounded-lg transition-colors">
                                            <i data-lucide="more-vertical" class="w-5 h-5 text-slate-500"></i>
                                        </button>
                                        <!-- Dropdown Menu -->
                                        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" class="absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-xl shadow-xl z-[9999] overflow-hidden">
                                            <div class="p-2">
                                                <a href="{{ route('tenants.show', $tenant) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 rounded-lg transition-colors">
                                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                                    View Details
                                                </a>
                                                <a href="{{ route('tenants.edit', $tenant) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                                    <i data-lucide="edit" class="w-4 h-4"></i>
                                                    Edit Tenant
                                                </a>
                                                <form action="{{ route('tenants.destroy', $tenant) }}" method="POST" class="w-full" onsubmit="return confirm('Are you sure you want to delete this tenant?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="flex items-center gap-2 w-full px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                        Delete Tenant
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i data-lucide="users" class="w-12 h-12 text-slate-300"></i>
                                        <p class="text-lg font-medium">No tenants found</p>
                                        <p class="text-sm">Get started by adding your first tenant</p>
                                        <a href="{{ route('tenants.create') }}" class="mt-2 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                            <i data-lucide="plus" class="w-4 h-4"></i>
                                            Add Tenant
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($tenantDetails->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    <nav class="flex flex-col lg:flex-row items-center justify-between gap-4">
                        <div class="flex flex-col sm:flex-row items-center gap-4 order-2 lg:order-1">
                            <div class="text-sm text-slate-500">
                                Showing {{ $tenantDetails->firstItem() }} to {{ $tenantDetails->lastItem() }} of {{ $tenantDetails->total() }} results
                            </div>
                        </div>
                        <div class="flex items-center gap-1 order-1 lg:order-2">
                            {{-- Previous Page Link --}}
                            @if ($tenantDetails->onFirstPage())
                                <button disabled class="p-2 rounded-lg border border-slate-200 bg-white text-slate-300 cursor-not-allowed transition-all">
                                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                </button>
                            @else
                                <a href="{{ $tenantDetails->previousPageUrl() }}" class="p-2 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 transition-all">
                                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                </a>
                            @endif

                            {{-- Simplified Pagination --}}
                            @php
                                $currentPage = $tenantDetails->currentPage();
                                $lastPage = $tenantDetails->lastPage();
                                $window = 2; // Number of pages to show on each side of current page

                                // Calculate start and end of pagination window
                                $start = max(1, $currentPage - $window);
                                $end = min($lastPage, $currentPage + $window);

                                // Adjust if window is too small
                                if ($end - $start < $window * 2) {
                                    if ($start == 1) {
                                        $end = min($lastPage, $start + $window * 2);
                                    } elseif ($end == $lastPage) {
                                        $start = max(1, $end - $window * 2);
                                    }
                                }
                            @endphp

                            {{-- First page link if not in window --}}
                            @if ($start > 1)
                                <a href="{{ $tenantDetails->url(1) }}" class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-medium bg-white border border-slate-200 text-slate-600 hover:border-blue-400 hover:text-blue-600 transition-all">
                                    1
                                </a>
                                @if ($start > 2)
                                    <span class="px-2 text-slate-400">...</span>
                                @endif
                            @endif

                            {{-- Page numbers in window --}}
                            @for ($page = $start; $page <= $end; $page++)
                                @if ($page == $currentPage)
                                    <span class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-medium bg-blue-600 text-white shadow-md ring-2 ring-blue-600 ring-offset-2">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $tenantDetails->url($page) }}" class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-medium bg-white border border-slate-200 text-slate-600 hover:border-blue-400 hover:text-blue-600 transition-all">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endfor

                            {{-- Last page link if not in window --}}
                            @if ($end < $lastPage)
                                @if ($end < $lastPage - 1)
                                    <span class="px-2 text-slate-400">...</span>
                                @endif
                                <a href="{{ $tenantDetails->url($lastPage) }}" class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-medium bg-white border border-slate-200 text-slate-600 hover:border-blue-400 hover:text-blue-600 transition-all">
                                    {{ $lastPage }}
                                </a>
                            @endif

                            {{-- Next Page Link --}}
                            @if ($tenantDetails->hasMorePages())
                                <a href="{{ $tenantDetails->nextPageUrl() }}" class="p-2 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 transition-all">
                                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                </a>
                            @else
                                <button disabled class="p-2 rounded-lg border border-slate-200 bg-white text-slate-300 cursor-not-allowed transition-all">
                                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                </button>
                            @endif
                        </div>
                    </nav>
                </div>
            @endif
        </div>

        <!-- Advanced Filter Sidebar Drawer -->
        <div id="advanced-filter-drawer" class="fixed inset-y-0 right-0 h-[100dvh] w-96 bg-white border-l border-slate-200 shadow-xl z-50 transform translate-x-full transition-transform duration-300">
            <div class="h-full flex flex-col">
                <!-- Drawer Header -->
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-800">Advanced Filters</h3>
                            <p class="text-sm text-slate-500 mt-1">Filter tenants by multiple criteria</p>
                        </div>
                        <button id="close-filter-drawer" class="p-2 hover:bg-slate-100 rounded-lg transition-colors">
                            <i data-lucide="x" class="w-5 h-5 text-slate-500"></i>
                        </button>
                    </div>
                </div>

                <!-- Drawer Content -->
                <div class="flex-1 overflow-y-auto p-6">
                    <form method="GET" action="{{ route('tenants.index') }}" id="filter-form">
                        @foreach (request()->except('status', 'subscription_plan', 'created_from', 'created_to', 'has_domain', 'sort_by', 'sort_order', 'page') as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach

                        <div class="space-y-6">
                            <!-- Status Filter -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="status" value="" class="h-4 w-4 text-blue-600 border-slate-300 focus:ring-blue-500" {{ !request('status') ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-slate-700">All Statuses</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="status" value="active" class="h-4 w-4 text-blue-600 border-slate-300 focus:ring-blue-500" {{ request('status') == 'active' ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-slate-700">Active</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="status" value="inactive" class="h-4 w-4 text-blue-600 border-slate-300 focus:ring-blue-500" {{ request('status') == 'inactive' ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-slate-700">Inactive</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="status" value="suspended" class="h-4 w-4 text-blue-600 border-slate-300 focus:ring-blue-500" {{ request('status') == 'suspended' ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-slate-700">Suspended</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Subscription Plan Filter -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Subscription Plan</label>
                                <select name="subscription_plan" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">All Plans</option>
                                    <option value="Free" {{ request('subscription_plan') == 'Free' ? 'selected' : '' }}>Free</option>
                                    <option value="Premium" {{ request('subscription_plan') == 'Premium' ? 'selected' : '' }}>Premium</option>
                                    <option value="Enterprise" {{ request('subscription_plan') == 'Enterprise' ? 'selected' : '' }}>Enterprise</option>
                                    <option value="Standard" {{ request('subscription_plan') == 'Standard' ? 'selected' : '' }}>Standard</option>
                                    <option value="Basic" {{ request('subscription_plan') == 'Basic' ? 'selected' : '' }}>Basic</option>
                                    <option value="Trial" {{ request('subscription_plan') == 'Trial' ? 'selected' : '' }}>Trial</option>
                                </select>
                            </div>

                            <!-- Date Range Filter -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Created Date Range</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs text-slate-500 mb-1">From</label>
                                        <input type="date" name="created_from" value="{{ request('created_from') }}" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-slate-500 mb-1">To</label>
                                        <input type="date" name="created_to" value="{{ request('created_to') }}" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </div>
                            </div>

                            <!-- Has Domain Filter -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Domain Status</label>
                                <select name="has_domain" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">All</option>
                                    <option value="1" {{ request('has_domain') == '1' ? 'selected' : '' }}>Has Domain</option>
                                    <option value="0" {{ request('has_domain') == '0' ? 'selected' : '' }}>No Domain</option>
                                </select>
                            </div>

                            <!-- Sort Options -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Sort By</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <select name="sort_by" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Created Date</option>
                                            <option value="school_name" {{ request('sort_by') == 'school_name' ? 'selected' : '' }}>School Name</option>
                                            <option value="tenant_id" {{ request('sort_by') == 'tenant_id' ? 'selected' : '' }}>Tenant ID</option>
                                            <option value="status" {{ request('sort_by') == 'status' ? 'selected' : '' }}>Status</option>
                                        </select>
                                    </div>
                                    <div>
                                        <select name="sort_order" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descending</option>
                                            <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Ascending</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Drawer Footer -->
                <div class="p-6 border-t border-gray-200 bg-slate-50">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <a href="{{ route('tenants.index', request()->except('status', 'subscription_plan', 'created_from', 'created_to', 'has_domain', 'sort_by', 'sort_order', 'page')) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 border border-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-50 transition-colors text-sm w-full">
                            <i data-lucide="x" class="w-4 h-4"></i>
                            Clear All
                        </a>
                        <button type="submit" form="filter-form" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors text-sm w-full">
                            <i data-lucide="filter" class="w-4 h-4"></i>
                            Apply Filters
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Backdrop -->
        <div id="filter-backdrop" class="fixed inset-0 bg-black/50 z-40 hidden"></div>

    </div>

    @push('styles')
        <style>
            /* Hide scrollbar but keep functionality */
            .scrollbar-hide {
                -ms-overflow-style: none !important;
                /* IE and Edge */
                scrollbar-width: none !important;
                /* Firefox */
                overflow: -moz-scrollbars-none !important;
                /* Older Firefox */
            }

            .scrollbar-hide::-webkit-scrollbar {
                display: none !important;
                /* Chrome, Safari and Opera */
                width: 0 !important;
                height: 0 !important;
                background: transparent !important;
            }

            .scrollbar-hide::-webkit-scrollbar-thumb {
                background: transparent !important;
            }

            .scrollbar-hide::-webkit-scrollbar-track {
                background: transparent !important;
            }
        </style>
    @endpush

    @push('scripts')
        <!-- Alpine.js CDN -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <script>
            // Simple event listener to close other dropdowns when one opens
            document.addEventListener('alpine:init', () => {
                // Listen for close-other-dropdowns event
                document.addEventListener('close-other-dropdowns', (e) => {
                    const exceptId = e.detail.except;
                    // Close all dropdowns except the one that triggered the event
                    document.querySelectorAll('[x-data]').forEach(el => {
                        const component = Alpine.$data(el);
                        if (component && component.open && el !== e.target.closest('[x-data]')) {
                            component.open = false;
                        }
                    });
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                console.log('Tenant index script loaded');
                // Initialize Lucide icons
                lucide.createIcons();

                // Advanced Filter Sidebar Drawer Elements
                const filterToggle = document.getElementById('advanced-filter-toggle');
                const filterDrawer = document.getElementById('advanced-filter-drawer');
                const filterBackdrop = document.getElementById('filter-backdrop');
                const closeButtons = document.querySelectorAll('#close-filter-drawer');

                // Open filter drawer
                if (filterToggle && filterDrawer) {
                    filterToggle.addEventListener('click', function() {
                        console.log('Button clicked');
                        filterDrawer.classList.remove('translate-x-full');
                        filterBackdrop.classList.remove('hidden');
                        document.body.style.overflow = 'hidden'; // Prevent scrolling
                    });
                }

                // Close filter drawer (only if drawer and backdrop exist)
                if (filterDrawer && filterBackdrop) {
                    closeButtons.forEach(button => {
                        button.addEventListener('click', function() {
                            filterDrawer.classList.add('translate-x-full');
                            filterBackdrop.classList.add('hidden');
                            document.body.style.overflow = ''; // Restore scrolling
                        });
                    });

                    // Close drawer when clicking on backdrop
                    filterBackdrop.addEventListener('click', function() {
                        filterDrawer.classList.add('translate-x-full');
                        filterBackdrop.classList.add('hidden');
                        document.body.style.overflow = ''; // Restore scrolling
                    });

                    // Close drawer with Escape key
                    document.addEventListener('keydown', function(event) {
                        if (event.key === 'Escape' && !filterDrawer.classList.contains('translate-x-full')) {
                            filterDrawer.classList.add('translate-x-full');
                            filterBackdrop.classList.add('hidden');
                            document.body.style.overflow = ''; // Restore scrolling
                        }
                    });
                }

                // Auto-submit search when typing stops (debounced)
                let searchTimeout;
                const searchInput = document.querySelector('input[name="search"]');
                if (searchInput) {
                    searchInput.addEventListener('input', function() {
                        clearTimeout(searchTimeout);
                        searchTimeout = setTimeout(() => {
                            this.form.submit();
                        }, 500); // Submit after 500ms of inactivity
                    });
                }

                // Date range validation
                const createdFromInput = document.querySelector('input[name="created_from"]');
                const createdToInput = document.querySelector('input[name="created_to"]');

                if (createdFromInput && createdToInput) {
                    createdFromInput.addEventListener('change', function() {
                        if (this.value && createdToInput.value && this.value > createdToInput.value) {
                            createdToInput.value = this.value;
                        }
                    });

                    createdToInput.addEventListener('change', function() {
                        if (this.value && createdFromInput.value && this.value < createdFromInput.value) {
                            createdFromInput.value = this.value;
                        }
                    });
                }

                // Dropdown toggle is now handled by Alpine.js

                // Reset form button
                const clearAllButton = document.querySelector('a[href*="tenants.index"]');
                if (clearAllButton) {
                    clearAllButton.addEventListener('click', function(e) {
                        e.preventDefault();

                        // Clear all form inputs
                        const form = document.getElementById('filter-form');
                        if (form) {
                            const inputs = form.querySelectorAll('input, select');
                            inputs.forEach(input => {
                                if (input.type === 'radio' || input.type === 'checkbox') {
                                    input.checked = false;
                                } else if (input.type !== 'hidden') {
                                    input.value = '';
                                }
                            });

                            // Uncheck all radio buttons
                            const radios = form.querySelectorAll('input[type="radio"]');
                            radios.forEach(radio => {
                                radio.checked = false;
                            });

                            // Submit the form
                            form.submit();
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection

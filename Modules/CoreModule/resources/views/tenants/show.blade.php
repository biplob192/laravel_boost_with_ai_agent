@extends('layouts.master_dashboard')

@section('title', 'Tenant Details - ' . $tenant->school_name)

@section('page-title', 'Tenant Details')
@section('page-subtitle', 'Tenant ID: ' . $tenant->tenant_id)

@section('page-title-right-content')
    <div class="flex items-center gap-3">
        <a href="{{ route('tenants.edit', $tenant) }}" class="inline-flex items-center gap-2 px-4 py-2 border border-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-50 transition-colors">
            <i data-lucide="edit" class="w-4 h-4"></i>
            Edit
        </a>
        <a href="{{ route('tenants.index') }}" class="inline-flex items-center gap-2 px-4 py-2 border border-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-50 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to List
        </a>
    </div>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Basic Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- School Details Card -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h2 class="text-lg font-semibold text-slate-800">School Information</h2>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">School Name</p>
                                <p class="text-slate-800 font-medium">{{ $tenant->school_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Tenant ID</p>
                                <p class="text-slate-800 font-mono font-medium">{{ $tenant->tenant_id }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Status</p>
                                @php
                                    $statusColors = [
                                        'active' => 'bg-emerald-100 text-emerald-800',
                                        'inactive' => 'bg-slate-100 text-slate-800',
                                        'suspended' => 'bg-red-100 text-red-800',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$tenant->status] ?? 'bg-slate-100 text-slate-800' }}">
                                    {{ ucfirst($tenant->status) }}
                                </span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Domain</p>
                                @if ($tenant->domain)
                                    <p class="text-slate-800 font-medium">{{ $tenant->domain }}</p>
                                @else
                                    <p class="text-slate-400">Not set</p>
                                @endif
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="pt-4 border-t border-slate-100">
                            <h3 class="text-md font-semibold text-slate-700 mb-4">Contact Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <p class="text-sm font-medium text-slate-500 mb-1">Email Address</p>
                                    @if ($tenant->email)
                                        <a href="mailto:{{ $tenant->email }}" class="text-blue-600 hover:text-blue-800 font-medium">{{ $tenant->email }}</a>
                                    @else
                                        <p class="text-slate-400">Not provided</p>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-slate-500 mb-1">Phone Number</p>
                                    @if ($tenant->phone)
                                        <p class="text-slate-800 font-medium">{{ $tenant->phone }}</p>
                                    @else
                                        <p class="text-slate-400">Not provided</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        @if ($tenant->address)
                            <div class="pt-4 border-t border-slate-100">
                                <h3 class="text-md font-semibold text-slate-700 mb-2">Address</h3>
                                <p class="text-slate-700 whitespace-pre-line">{{ $tenant->address }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Subscription Details Card -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h2 class="text-lg font-semibold text-slate-800">Subscription Details</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Subscription Plan</p>
                                @if ($tenant->subscription_plan)
                                    <p class="text-slate-800 font-medium">{{ $tenant->subscription_plan }}</p>
                                @else
                                    <p class="text-slate-400">Not set</p>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Expiry Date</p>
                                @if ($tenant->subscription_expires_at)
                                    <div class="flex items-center gap-2">
                                        <p class="text-slate-800 font-medium">{{ $tenant->subscription_expires_at->format('F d, Y') }}</p>
                                        @if ($tenant->subscription_expires_at->isPast())
                                            <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Expired</span>
                                        @elseif($tenant->subscription_expires_at->diffInDays(now()) <= 30)
                                            <span class="px-2 py-1 text-xs font-medium bg-amber-100 text-amber-800 rounded-full">Expiring soon</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-medium bg-emerald-100 text-emerald-800 rounded-full">Active</span>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-slate-400">No expiry date set</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Logo & Actions -->
            <div class="space-y-6">
                <!-- Logo Card -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h2 class="text-lg font-semibold text-slate-800">School Logo</h2>
                    </div>
                    <div class="p-6">
                        @if ($tenant->logo)
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-48 h-48 border-2 border-slate-200 rounded-xl overflow-hidden bg-slate-50 mb-4">
                                    <img src="{{ Storage::url($tenant->logo) }}" alt="{{ $tenant->school_name }} Logo" class="w-full h-full object-contain p-4">
                                </div>
                                <p class="text-sm text-slate-500 text-center">Logo uploaded for {{ $tenant->school_name }}</p>
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center py-8">
                                <div class="w-32 h-32 border-2 border-dashed border-slate-300 rounded-xl flex items-center justify-center mb-4">
                                    <i data-lucide="image" class="w-12 h-12 text-slate-300"></i>
                                </div>
                                <p class="text-sm text-slate-500 text-center">No logo uploaded</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Actions Card -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h2 class="text-lg font-semibold text-slate-800">Actions</h2>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('tenants.edit', $tenant) }}" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-blue-50 text-blue-700 font-medium rounded-lg hover:bg-blue-100 transition-colors">
                            <i data-lucide="edit" class="w-4 h-4"></i>
                            Edit Tenant Details
                        </a>

                        <form action="{{ route('tenants.destroy', $tenant) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this tenant? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-red-50 text-red-700 font-medium rounded-lg hover:bg-red-100 transition-colors">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                Delete Tenant
                            </button>
                        </form>

                        <!-- Status Actions -->
                        <div class="pt-4 border-t border-slate-100">
                            <h3 class="text-sm font-semibold text-slate-700 mb-3">Quick Status Update</h3>
                            <div class="space-y-2">
                                @if ($tenant->status != 'active')
                                    <form action="{{ route('tenants.update', $tenant) }}" method="POST" class="inline w-full">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="active">
                                        <input type="hidden" name="school_name" value="{{ $tenant->school_name }}">
                                        <input type="hidden" name="tenant_id" value="{{ $tenant->tenant_id }}">
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm bg-emerald-50 text-emerald-700 rounded-lg hover:bg-emerald-100 transition-colors">
                                            Mark as Active
                                        </button>
                                    </form>
                                @endif

                                @if ($tenant->status != 'inactive')
                                    <form action="{{ route('tenants.update', $tenant) }}" method="POST" class="inline w-full">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="inactive">
                                        <input type="hidden" name="school_name" value="{{ $tenant->school_name }}">
                                        <input type="hidden" name="tenant_id" value="{{ $tenant->tenant_id }}">
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm bg-slate-50 text-slate-700 rounded-lg hover:bg-slate-100 transition-colors">
                                            Mark as Inactive
                                        </button>
                                    </form>
                                @endif

                                @if ($tenant->status != 'suspended')
                                    <form action="{{ route('tenants.update', $tenant) }}" method="POST" class="inline w-full">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="suspended">
                                        <input type="hidden" name="school_name" value="{{ $tenant->school_name }}">
                                        <input type="hidden" name="tenant_id" value="{{ $tenant->tenant_id }}">
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-colors">
                                            Suspend Tenant
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Metadata Card -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h2 class="text-lg font-semibold text-slate-800">Metadata</h2>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex justify-between items-center">
                            <p class="text-sm text-slate-500">Created</p>
                            <p class="text-sm font-medium text-slate-800">{{ $tenant->created_at->format('M d, Y H:i') }}</p>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-sm text-slate-500">Last Updated</p>
                            <p class="text-sm font-medium text-slate-800">{{ $tenant->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                        @if ($tenant->subscription_expires_at)
                            <div class="flex justify-between items-center">
                                <p class="text-sm text-slate-500">Subscription Expires</p>
                                <p class="text-sm font-medium text-slate-800">{{ $tenant->subscription_expires_at->format('M d, Y') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize Lucide icons
                lucide.createIcons();
            });
        </script>
    @endpush
@endsection

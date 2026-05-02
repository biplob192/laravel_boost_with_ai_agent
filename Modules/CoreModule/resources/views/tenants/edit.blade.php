@extends('layouts.master_dashboard')

@section('title', 'Edit Tenant')

@section('page-title', 'Edit Tenant')
@section('page-subtitle', 'Update tenant details for ' . $tenant->school_name)

@section('page-title-right-content')
    <a href="{{ route('tenants.index') }}" class="inline-flex items-center gap-2 px-4 py-2 border border-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-50 transition-colors">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Back to List
    </a>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- Form Container -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <form action="{{ route('tenants.update', $tenant) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- Tenant Selection -->
                <div class="space-y-4">
                    <h2 class="text-lg font-semibold text-slate-800">Basic Information</h2>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Tenant Selection (readonly or disabled for edit) -->
                        <div>
                            <label for="tenant_id" class="block text-sm font-medium text-slate-700 mb-2">
                                Tenant ID <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="tenant_id" id="tenant_id" value="{{ old('tenant_id', $tenant->tenant_id) }}" required readonly class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-slate-700 bg-slate-50 cursor-not-allowed @error('tenant_id') border-red-300 @enderror">
                            <p class="mt-1 text-xs text-slate-500">Tenant ID cannot be changed after creation.</p>
                            @error('tenant_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- School Name -->
                        <div>
                            <label for="school_name" class="block text-sm font-medium text-slate-700 mb-2">
                                School Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="school_name" id="school_name" value="{{ old('school_name', $tenant->school_name) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('school_name') border-red-300 @enderror" placeholder="Enter school name">
                            @error('school_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                                Email Address
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email', $tenant->email) }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('email') border-red-300 @enderror" placeholder="school@example.com">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-700 mb-2">
                                Phone Number
                            </label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $tenant->phone) }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('phone') border-red-300 @enderror" placeholder="+1 (555) 123-4567">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-slate-700 mb-2">
                            Address
                        </label>
                        <textarea name="address" id="address" rows="3" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('address') border-red-300 @enderror" placeholder="Enter full address">{{ old('address', $tenant->address) }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Domain & Status -->
                <div class="space-y-4">
                    <h2 class="text-lg font-semibold text-slate-800">Domain & Status</h2>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <label for="domain" class="block text-sm font-medium text-slate-700 mb-2">
                                Domain
                            </label>
                            <input type="text" name="domain" id="domain" value="{{ old('domain', $tenant->domain) }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('domain') border-red-300 @enderror" placeholder="school.example.com">
                            <p class="mt-1 text-xs text-slate-500">Leave blank to auto-generate as: <span class="font-mono text-slate-700">{{ $tenant->tenant_id }}.localhost</span></p>
                            @error('domain')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-slate-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" id="status" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('status') border-red-300 @enderror">
                                <option value="active" {{ old('status', $tenant->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $tenant->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="suspended" {{ old('status', $tenant->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Subscription Information -->
                <div class="space-y-4">
                    <h2 class="text-lg font-semibold text-slate-800">Subscription Information</h2>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <label for="subscription_plan" class="block text-sm font-medium text-slate-700 mb-2">
                                Subscription Plan
                            </label>
                            <input type="text" name="subscription_plan" id="subscription_plan" value="{{ old('subscription_plan', $tenant->subscription_plan) }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('subscription_plan') border-red-300 @enderror" placeholder="e.g., Premium, Basic, Enterprise">
                            @error('subscription_plan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="subscription_expires_at" class="block text-sm font-medium text-slate-700 mb-2">
                                Subscription Expiry Date
                            </label>
                            <input type="date" name="subscription_expires_at" id="subscription_expires_at" value="{{ old('subscription_expires_at', $tenant->subscription_expires_at ? $tenant->subscription_expires_at->format('Y-m-d') : '') }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('subscription_expires_at') border-red-300 @enderror">
                            @error('subscription_expires_at')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Logo Upload -->
                <div class="space-y-4">
                    <h2 class="text-lg font-semibold text-slate-800">School Logo</h2>

                    <div class="space-y-4">
                        <!-- Current Logo Preview -->
                        @if ($tenant->logo)
                            <div>
                                <p class="text-sm font-medium text-slate-700 mb-2">Current Logo</p>
                                <div class="flex items-center gap-4">
                                    <div class="w-20 h-20 border border-slate-200 rounded-lg overflow-hidden bg-slate-50">
                                        <img src="{{ Storage::url($tenant->logo) }}" alt="School Logo" class="w-full h-full object-contain p-2">
                                    </div>
                                    <div class="text-sm text-slate-600">
                                        <p>Current logo is set.</p>
                                        <p class="text-xs text-slate-500 mt-1">Upload a new logo to replace it.</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Logo Upload Field -->
                        <div>
                            <label for="logo" class="block text-sm font-medium text-slate-700 mb-2">
                                {{ $tenant->logo ? 'Upload New Logo' : 'Upload Logo' }} (Optional)
                            </label>
                            <div class="flex items-center gap-4">
                                <div class="flex-1">
                                    <input type="file" name="logo" id="logo" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    <p class="mt-2 text-xs text-slate-500">Accepted formats: JPEG, PNG, JPG, GIF, SVG. Max size: 2MB</p>
                                </div>
                            </div>
                            @error('logo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-100">
                    <a href="{{ route('tenants.index') }}" class="px-5 py-2.5 border border-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-50 transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Update Tenant
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize Lucide icons
                lucide.createIcons();

                // Preview logo upload
                const logoInput = document.getElementById('logo');
                if (logoInput) {
                    logoInput.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            // You could add preview functionality here
                            console.log('File selected:', file.name);
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection

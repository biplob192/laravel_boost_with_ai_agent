@extends('coremodule::layouts.master')

@section('title', 'Designation Details')

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $designation->title }}</h1>
                <p class="text-gray-600 mt-2">Designation details and associated teachers.</p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('designations.edit', $designation) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center">
                    <i class="fas fa-edit mr-2"></i> Edit
                </a>
                <a href="{{ route('designations.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded-lg flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Back
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Basic Information</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Title</p>
                        <p class="font-medium">{{ $designation->title }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Description</p>
                        <p class="font-medium">{{ $designation->description ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Display Order</p>
                        <p class="font-medium">{{ $designation->order }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Status & Metadata</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        @if ($designation->is_active)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Active
                            </span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Inactive
                            </span>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Created</p>
                        <p class="font-medium">{{ $designation->created_at->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Last Updated</p>
                        <p class="font-medium">{{ $designation->updated_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('designations.edit', $designation) }}" class="block w-full text-center bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-medium py-2 px-4 rounded-lg">
                        <i class="fas fa-edit mr-2"></i> Edit Designation
                    </a>
                    <form action="{{ route('designations.destroy', $designation) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this designation?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full text-center bg-red-50 hover:bg-red-100 text-red-700 font-medium py-2 px-4 rounded-lg">
                            <i class="fas fa-trash mr-2"></i> Delete Designation
                        </button>
                    </form>
                    <a href="{{ route('designations.create') }}" class="block w-full text-center bg-green-50 hover:bg-green-100 text-green-700 font-medium py-2 px-4 rounded-lg">
                        <i class="fas fa-plus mr-2"></i> Create Another
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Associated Teachers</h3>

            @if ($designation->teachers->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($designation->teachers as $teacher)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">{{ $teacher->user->name ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-gray-600">{{ $teacher->user->email ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-gray-600">{{ $teacher->created_at->format('M d, Y') }}</div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="mt-4 text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    This designation cannot be deleted while it is assigned to teachers.
                </p>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-users text-4xl text-gray-300 mb-2"></i>
                    <p class="text-gray-500">No teachers are assigned to this designation yet.</p>
                    <p class="text-sm text-gray-400 mt-1">Teachers can be assigned this designation when creating or editing their profiles.</p>
                </div>
            @endif
        </div>
    </div>
@endsection

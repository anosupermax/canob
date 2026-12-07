@extends('layouts.admin')

@section('title', 'Enquiry Details')
@section('header', 'Enquiry: ' . $enquiry->full_name)

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('admin.enquiries.index') }}" class="text-sm text-primary hover:underline">← Back to Enquiries</a>
        <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" onsubmit="return confirm('Delete this enquiry?')">
            @csrf @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-50 text-red-600 rounded-lg text-sm font-medium hover:bg-red-100 transition-colors">Delete</button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide">Client Information</h3>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Full Name</label>
                <p class="text-sm text-dark font-medium">{{ $enquiry->full_name }}</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Email</label>
                <p class="text-sm text-dark">{{ $enquiry->email }}</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Phone / WhatsApp</label>
                <p class="text-sm text-dark">{{ $enquiry->phone ?: '-' }}</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Destination of Interest</label>
                <p class="text-sm text-dark">{{ $enquiry->preferred_country ?: '-' }}</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Service Needed</label>
                <p class="text-sm text-dark">{{ $enquiry->preferred_course ?: '-' }}</p>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide">Message</h3>
                <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $enquiry->message ?: 'No message provided.' }}</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-3">Details</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Date Submitted</span>
                        <span class="text-sm text-dark">{{ $enquiry->created_at->format('M d, Y \a\t g:i A') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Current Status</span>
                        @php
                            $statusColors = [
                                'new' => 'bg-blue-100 text-blue-700',
                                'contacted' => 'bg-yellow-100 text-yellow-700',
                                'processing' => 'bg-purple-100 text-purple-700',
                                'completed' => 'bg-green-100 text-green-700',
                            ];
                        @endphp
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $statusColors[$enquiry->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($enquiry->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mt-6">
        <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-4">Update Enquiry</h3>
        <form action="{{ route('admin.enquiries.update', $enquiry) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none">
                        <option value="new" {{ old('status', $enquiry->status) === 'new' ? 'selected' : '' }}>New</option>
                        <option value="contacted" {{ old('status', $enquiry->status) === 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="processing" {{ old('status', $enquiry->status) === 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ old('status', $enquiry->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Admin Notes</label>
                <textarea name="admin_notes" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none" placeholder="Add internal notes about this enquiry...">{{ old('admin_notes', $enquiry->admin_notes) }}</textarea>
            </div>

            <button type="submit" class="px-6 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-600 transition-colors">Update Enquiry</button>
        </form>
    </div>
</div>
@endsection

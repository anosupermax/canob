@extends('layouts.admin')

@section('title', 'Enquiries')
@section('header', 'Manage Enquiries')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-bold text-dark">All Enquiries</h2>
    <div class="text-sm text-gray-500">{{ $enquiries->total() }} total</div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <form action="{{ route('admin.enquiries.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, or phone..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-sm">
        </div>
        <div class="min-w-[160px]">
            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Status</label>
            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none text-sm">
                <option value="">All Statuses</option>
                <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                <option value="contacted" {{ request('status') === 'contacted' ? 'selected' : '' }}>Contacted</option>
                <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-600 transition-colors">Filter</button>
        @if(request('search') || request('status'))
            <a href="{{ route('admin.enquiries.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">Clear</a>
        @endif
    </form>
</div>

<div class="flex flex-wrap gap-3 mb-6">
    <a href="{{ route('admin.enquiries.index') }}" class="px-3 py-1.5 rounded-full text-xs font-medium {{ !request('status') ? 'bg-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">All</a>
    <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="px-3 py-1.5 rounded-full text-xs font-medium {{ request('status') === 'new' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">New</a>
    <a href="{{ route('admin.enquiries.index', ['status' => 'contacted']) }}" class="px-3 py-1.5 rounded-full text-xs font-medium {{ request('status') === 'contacted' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Contacted</a>
    <a href="{{ route('admin.enquiries.index', ['status' => 'processing']) }}" class="px-3 py-1.5 rounded-full text-xs font-medium {{ request('status') === 'processing' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Processing</a>
    <a href="{{ route('admin.enquiries.index', ['status' => 'completed']) }}" class="px-3 py-1.5 rounded-full text-xs font-medium {{ request('status') === 'completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Completed</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Destination</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Service</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($enquiries as $enquiry)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-dark">{{ $enquiry->full_name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $enquiry->email }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $enquiry->phone ?: '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $enquiry->preferred_country ?: '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $enquiry->preferred_course ?: '-' }}</td>
                    <td class="px-6 py-4">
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
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $enquiry->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-right text-sm space-x-2 whitespace-nowrap">
                        <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="text-primary hover:underline">View</a>
                        <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" class="inline" onsubmit="return confirm('Delete this enquiry?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">No enquiries found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $enquiries->withQueryString()->links() }}</div>
@endsection

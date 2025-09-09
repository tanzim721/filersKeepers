@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold">Dashboard - Welcome {{ Auth::user()->name }}!</h2>
        <div class="space-x-2">
            <a href="{{ route('tickets.create') }}" 
               class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                Create New Ticket
            </a>
            <form method="POST" action="{{ route('sync.all') }}" class="inline">
                @csrf
                <button class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Sync All
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sync Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($tickets as $ticket)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $ticket->title }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ Str::limit($ticket->description, 50) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($ticket->status === 'open') bg-red-100 text-red-800
                            @elseif($ticket->status === 'in_progress') bg-yellow-100 text-yellow-800
                            @elseif($ticket->status === 'resolved') bg-green-100 text-green-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if($ticket->sync_status === 'synced') bg-green-100 text-green-800
                            @elseif($ticket->sync_status === 'failed') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst(str_replace('_', ' ', $ticket->sync_status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <a href="{{ route('tickets.edit', $ticket) }}" 
                           class="text-blue-600 hover:text-blue-900">Edit</a>
                        
                        @if($ticket->sync_status !== 'synced')
                        <form method="POST" action="{{ route('sync.single', $ticket) }}" class="inline">
                            @csrf
                            <button class="text-green-600 hover:text-green-900">Sync</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        No tickets found. <a href="{{ route('tickets.create') }}" class="text-blue-600 hover:text-blue-900">Create your first ticket</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Activity Logs')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Activity Logs</h1>

<table class="w-full bg-white rounded shadow overflow-hidden">
    <thead class="bg-gray-50 border-b text-gray-600">
        <tr>
            <th class="px-4 py-3">#</th>
            <th class="px-4 py-3">User</th>
            <th class="px-4 py-3">Action</th>
            <th class="px-4 py-3">Description</th>
            <th class="px-4 py-3">Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($logs as $log)
        <tr class="border-b hover:bg-gray-50">
            <td class="px-4 py-3">{{ $loop->iteration + ($logs->currentPage()-1)*$logs->perPage() }}</td>
            <td class="px-4 py-3">{{ $log->user ? $log->user->name : 'System' }}</td>
            <td class="px-4 py-3">{{ $log->action }}</td>
            <td class="px-4 py-3">{{ $log->description }}</td>
            <td class="px-4 py-3">{{ $log->created_at->format('d M Y H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-4">{{ $logs->links() }}</div>
@endsection

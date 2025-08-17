<x-layouts.app>
@section('page-content')
<h1 class="text-2xl font-bold mb-6">Leave Requests</h1>

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('leaves.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
    Apply for Leave
</a>

<table class="w-full table-auto border-collapse border border-gray-200">
    <thead>
        <tr class="bg-gray-100">
            <th class="border border-gray-300 px-4 py-2">Start Date</th>
            <th class="border border-gray-300 px-4 py-2">End Date</th>
            <th class="border border-gray-300 px-4 py-2">Days</th>
            <th class="border border-gray-300 px-4 py-2">Type</th>
            <th class="border border-gray-300 px-4 py-2">Status</th>
            <th class="border border-gray-300 px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($leaves as $leave)
        <tr>
            <td class="border border-gray-300 px-4 py-2">{{ optional($leave->start_date)->format('Y-m-d') ?? '-' }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ optional($leave->end_date)->format('Y-m-d') ?? '-' }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ $leave->days }}</td>
            <td class="border border-gray-300 px-4 py-2 capitalize">{{ $leave->type }}</td>
            <td class="border border-gray-300 px-4 py-2 capitalize">{{ $leave->status }}</td>
            <td class="border border-gray-300 px-4 py-2 space-x-2">
                <a href="{{ route('leaves.show', $leave) }}" class="text-blue-600 hover:underline">View</a>

                @if($leave->status === 'pending' && auth()->id() === $leave->user_id)
                    <a href="{{ route('leaves.edit', $leave) }}" class="text-yellow-600 hover:underline">Edit</a>
                @endif

                @if(optional(auth()->user()->role)->name === 'Manager' && $leave->status === 'pending')
                    <form method="POST" action="{{ route('leaves.approve', $leave) }}" class="inline">
                        @csrf
                        <input type="hidden" name="status" value="approved">
                        <button type="submit" class="text-green-600 hover:underline">Approve</button>
                    </form>
                    <form method="POST" action="{{ route('leaves.approve', $leave) }}" class="inline ml-2">
                        @csrf
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="text-red-600 hover:underline">Reject</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="border border-gray-300 px-4 py-2 text-center">No leaves found.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="mt-4">
    {{ $leaves->links() }}
</div>
@endsection
</x-layouts.app>

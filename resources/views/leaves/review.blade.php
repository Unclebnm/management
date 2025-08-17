<x-layouts.app>
@section('page-content')
<h1 class="text-2xl font-bold mb-6">Review Leaves</h1>

<table class="w-full table-auto border-collapse border border-gray-200">
    <thead>
        <tr class="bg-gray-100">
            <th>User</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Days</th>
            <th>Type</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($leaves as $leave)
        <tr>
            <td>{{ optional($leave->user)->name ?? '-' }}</td>
            <td>{{ optional($leave->start_date)->format('Y-m-d') ?? '-' }}</td>
            <td>{{ optional($leave->end_date)->format('Y-m-d') ?? '-' }}</td>
            <td>{{ $leave->days }}</td>
            <td>{{ $leave->type }}</td>
            <td>{{ $leave->status }}</td>
            <td>
                <form method="POST" action="{{ route('leaves.approve', $leave) }}" class="inline">
                    @csrf
                    <input type="hidden" name="status" value="approved">
                    <button class="text-green-600 hover:underline">Approve</button>
                </form>
                <form method="POST" action="{{ route('leaves.approve', $leave) }}" class="inline ml-2">
                    @csrf
                    <input type="hidden" name="status" value="rejected">
                    <button class="text-red-600 hover:underline">Reject</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center p-4">No leaves to review.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="mt-4">
    {{ $leaves->links() }}
</div>
@endsection
</x-layouts.app>

<x-layouts.app>

@section('page-content')
<h1 class="text-2xl font-bold mb-6">Leave Details</h1>

<div class="max-w-lg bg-white p-6 rounded shadow">
    <p><strong>Applicant:</strong> {{ $leave->user->name }}</p>
    <p><strong>Department:</strong> {{ $leave->user->department?->name ?? 'N/A' }}</p>
    <p><strong>Start Date:</strong> {{ $leave->start_date->format('Y-m-d') }}</p>
    <p><strong>End Date:</strong> {{ $leave->end_date->format('Y-m-d') }}</p>
    <p><strong>Days:</strong> {{ $leave->days }}</p>
    <p><strong>Type:</strong> {{ ucfirst($leave->type) }}</p>
    <p><strong>Status:</strong> <span class="capitalize">{{ $leave->status }}</span></p>
    <p><strong>Reason:</strong> {{ $leave->reason ?? 'N/A' }}</p>

    @if($leave->manager)
        <p><strong>Approved/Rejected by:</strong> {{ $leave->manager->name }}</p>
        <p><strong>Approved At:</strong> {{ $leave->approved_at?->format('Y-m-d H:i') ?? 'N/A' }}</p>
    @endif
</div>

<a href="{{ route('leaves.index') }}" class="inline-block mt-4 text-blue-600 hover:underline">Back to Leaves</a>
@endsection
</x-layouts.app>
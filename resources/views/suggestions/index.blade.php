<x-layouts.app>
@section('page-content')
<h1 class="text-2xl font-bold mb-6">Suggestions</h1>

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('suggestions.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
    Add Suggestion
</a>

<table class="w-full table-auto border-collapse border border-gray-200">
    <thead>
        <tr class="bg-gray-100">
            <th class="border border-gray-300 px-4 py-2">User</th>
            <th class="border border-gray-300 px-4 py-2">Department</th>
            <th class="border border-gray-300 px-4 py-2">Content</th>
            <th class="border border-gray-300 px-4 py-2">Submitted At</th>
            <th class="border border-gray-300 px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($suggestions as $suggestion)
        <tr>
            <td class="border border-gray-300 px-4 py-2">{{ optional($suggestion->user)->name ?? 'Unknown' }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ optional($suggestion->user->department)->name ?? '-' }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ $suggestion->content }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ optional($suggestion->created_at)->format('Y-m-d') ?? '-' }}</td>
            <td class="border border-gray-300 px-4 py-2">
                <a href="{{ route('suggestions.show', $suggestion) }}" class="text-blue-600 hover:underline">View</a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="border border-gray-300 px-4 py-2 text-center">No suggestions found.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="mt-4">
    {{ $suggestions->links() }}
</div>
@endsection
</x-layouts.app>

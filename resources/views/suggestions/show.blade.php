<x-layouts.app>

@section('page-content')
<h1 class="text-2xl font-bold mb-6">Suggestion Details</h1>

<div class="max-w-lg bg-white p-6 rounded shadow">
    <p><strong>Title:</strong> {{ $suggestion->title }}</p>
    <p><strong>Submitted by:</strong> {{ $suggestion->user->name }}</p>
    <p><strong>Status:</strong> <span class="capitalize">{{ $suggestion->status }}</span></p>
    <p><strong>Private:</strong> {{ $suggestion->is_private ? 'Yes' : 'No' }}</p>
    <p class="mt-4 whitespace-pre-line">{{ $suggestion->body }}</p>

    @if($suggestion->responses->count())
        <div class="mt-6 border-t pt-4">
            <h2 class="font-semibold mb-2">Manager Responses</h2>
            @foreach($suggestion->responses as $response)
                <div class="mb-4 p-4 bg-gray-50 rounded border">
                    <p>{{ $response->response }}</p>
                    <p class="text-sm text-gray-500 mt-2">By: {{ $response->manager->name }} on {{ $response->created_at->format('Y-m-d') }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>

<a href="{{ route('suggestions.index') }}" class="inline-block mt-4 text-blue-600 hover:underline">Back to Suggestions</a>
@endsection
</x-layouts.app>
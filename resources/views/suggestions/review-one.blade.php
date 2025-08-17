<x-layouts.app :title="__('Review Suggestion')">

    <div class="container mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Review Suggestion</h1>

        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-2">{{ $suggestion->title }}</h2>
            <p class="text-gray-700 mb-4">{{ $suggestion->body }}</p>

            <div class="mb-4">
                <span class="font-semibold">Submitted by:</span> 
                {{ $suggestion->user->name }} ({{ $suggestion->user->role->name }})
            </div>

            <div class="mb-4">
                <span class="font-semibold">Status:</span> 
                <span class="px-2 py-1 rounded text-sm 
                    {{ $suggestion->status === 'new' ? 'bg-yellow-200 text-yellow-800' : 
                       ($suggestion->status === 'reviewed' ? 'bg-blue-200 text-blue-800' : 
                       ($suggestion->status === 'implemented' ? 'bg-green-200 text-green-800' : 'bg-gray-200 text-gray-700')) }}">
                    {{ ucfirst($suggestion->status) }}
                </span>
            </div>

            <!-- Action Form -->
            <form method="POST" action="{{ route('suggestions.updateStatus', $suggestion->id) }}" class="flex gap-2">
                @csrf
                @method('PATCH')

                <button type="submit" name="status" value="reviewed"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    Mark as Reviewed
                </button>

                <button type="submit" name="status" value="implemented"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Mark as Implemented
                </button>

                <button type="submit" name="status" value="rejected"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                    Reject
                </button>
            </form>
        </div>

        <div class="mt-4">
            <a href="{{ route('suggestions.review') }}" 
               class="text-indigo-600 hover:underline">
                ← Back to Suggestions Review
            </a>
        </div>
    </div>

</x-layouts.app>

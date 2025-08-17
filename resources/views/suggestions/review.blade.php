<x-layouts.app>
<div class="container">
    <h1>Review Staff Suggestions</h1>

    @if($suggestions->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Staff Name</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suggestions as $suggestion)
                    <tr>
                        <td>{{ $suggestion->user->name }}</td>
                        <td>{{ $suggestion->title }}</td>
                        <td>{{ ucfirst($suggestion->status) }}</td>
                        <td>
                            <a href="{{ route('suggestions.show', $suggestion->id) }}" 
                               class="btn btn-primary btn-sm">View</a>
                            <!-- Optional: Add a form/button to mark as reviewed -->
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $suggestions->links() }} <!-- Pagination -->
    @else
        <p>No suggestions to review yet.</p>
    @endif
</div>


</x-layouts.app>
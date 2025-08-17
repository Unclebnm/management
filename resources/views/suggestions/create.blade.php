<x-layouts.app>

@section('page-content')
<h1 class="text-2xl font-bold mb-6">Add a Suggestion</h1>

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        <ul>
            @foreach ($errors->all() as $error)
                <li>- {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('suggestions.store') }}" method="POST" class="max-w-lg">
    @csrf

    <label for="title" class="block font-semibold mb-1">Title</label>
    <input type="text" name="title" id="title" value="{{ old('title') }}" required class="w-full mb-4 p-2 border rounded">

    <label for="body" class="block font-semibold mb-1">Details</label>
    <textarea name="body" id="body" rows="5" required class="w-full mb-4 p-2 border rounded">{{ old('body') }}</textarea>

    <label class="block font-semibold mb-1">Private (Visible only to managers)</label>
    <select name="is_private" class="w-full mb-4 p-2 border rounded" required>
        <option value="1" @if(old('is_private', '1') == '1') selected @endif>Yes</option>
        <option value="0" @if(old('is_private') == '0') selected @endif>No</option>
    </select>

    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Submit</button>
    <a href="{{ route('suggestions.index') }}" class="ml-4 text-gray-600 hover:underline">Cancel</a>
</form>
@endsection
</x-layouts.app>
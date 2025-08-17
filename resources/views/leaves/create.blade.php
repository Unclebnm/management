<x-layouts.app>

@section('page-content')
<h1 class="text-2xl font-bold mb-6">Apply for Leave</h1>

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        <ul>
            @foreach ($errors->all() as $error)
                <li>- {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('leaves.store') }}" method="POST" class="max-w-lg">
    @csrf

    <label for="start_date" class="block font-semibold mb-1">Start Date</label>
    <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}" required class="w-full mb-4 p-2 border rounded">

    <label for="end_date" class="block font-semibold mb-1">End Date</label>
    <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}" required class="w-full mb-4 p-2 border rounded">

    <label for="type" class="block font-semibold mb-1">Leave Type</label>
    <select name="type" id="type" required class="w-full mb-4 p-2 border rounded">
        <option value="">Select type</option>
        <option value="annual" @if(old('type')=='annual') selected @endif>Annual</option>
        <option value="sick" @if(old('type')=='sick') selected @endif>Sick</option>
        <option value="unpaid" @if(old('type')=='unpaid') selected @endif>Unpaid</option>
    </select>

    <label for="reason" class="block font-semibold mb-1">Reason (optional)</label>
    <textarea name="reason" id="reason" rows="4" class="w-full mb-4 p-2 border rounded">{{ old('reason') }}</textarea>

    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Submit</button>
    <a href="{{ route('leaves.index') }}" class="ml-4 text-gray-600 hover:underline">Cancel</a>
</form>
@endsection
</x-layouts.app>
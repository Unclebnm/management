<x-layouts.app>

@section('page-content')
<h1 class="text-2xl font-bold mb-6">Edit Staff Member</h1>

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        <ul>
            @foreach ($errors->all() as $error)
                <li>- {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('staff.update', $user) }}" method="POST" class="max-w-lg">
    @csrf
    @method('PUT')

    <label for="name" class="block font-semibold mb-1">Name</label>
    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required class="w-full mb-4 p-2 border rounded">

    <label for="email" class="block font-semibold mb-1">Email</label>
    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="w-full mb-4 p-2 border rounded">

    <label for="role_id" class="block font-semibold mb-1">Role</label>
    <select name="role_id" id="role_id" required class="w-full mb-4 p-2 border rounded">
        <option value="">Select Role</option>
        @foreach($roles as $role)
            <option value="{{ $role->id }}" @if(old('role_id', $user->role_id) == $role->id) selected @endif>{{ $role->name }}</option>
        @endforeach
    </select>

    <label for="department_id" class="block font-semibold mb-1">Department</label>
    <select name="department_id" id="department_id" class="w-full mb-4 p-2 border rounded">
        <option value="">Select Department</option>
        @foreach($departments as $department)
            <option value="{{ $department->id }}" @if(old('department_id', $user->department_id) == $department->id) selected @endif>{{ $department->name }}</option>
        @endforeach
    </select>

    <label for="position" class="block font-semibold mb-1">Position</label>
    <input type="text" name="position" id="position" value="{{ old('position', $user->position) }}" class="w-full mb-4 p-2 border rounded">

    <label for="hired_at" class="block font-semibold mb-1">Hired Date</label>
    <input type="date" name="hired_at" id="hired_at" value="{{ old('hired_at', $user->hired_at?->format('Y-m-d')) }}" class="w-full mb-4 p-2 border rounded">

    <label for="is_active" class="block font-semibold mb-1">Active Status</label>
    <select name="is_active" id="is_active" required class="w-full mb-4 p-2 border rounded">
        <option value="1" @if(old('is_active', $user->is_active) == '1') selected @endif>Active</option>
        <option value="0" @if(old('is_active', $user->is_active) == '0') selected @endif>Inactive</option>
    </select>

    <label for="password" class="block font-semibold mb-1">Password (leave blank to keep current)</label>
    <input type="password" name="password" id="password" class="w-full mb-4 p-2 border rounded">

    <button type="submit" class="bg-yellow-600 text-white px-6 py-2 rounded hover:bg-yellow-700">Update Staff</button>
    <a href="{{ route('staff.index') }}" class="ml-4 text-gray-600 hover:underline">Cancel</a>
</form>
@endsection
</x-layouts.app>
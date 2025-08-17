<x-layouts.app>

@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-xl font-bold mb-4">Staff Members</h1>
    <table class="table-auto w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2">Name</th>
                <th class="px-4 py-2">Role</th>
                <th class="px-4 py-2">Department</th>
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($staffs as $staff)
                <tr>
                    <td class="border px-4 py-2">{{ $staff->name ?? 'N/A' }}</td>
                    <td class="border px-4 py-2">{{ optional($staff->role)->name ?? 'No Role' }}</td>
                    <td class="border px-4 py-2">{{ optional($staff->department)->name ?? 'No Department' }}</td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('staff.edit', $staff->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('staff.destroy', $staff->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-2">No staff found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-4">{{ $staffs->links() }}</div>
</div>
@endsection

</x-layouts.app>



<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class StaffController extends Controller
{
    public function index()
    {
        // Authorize using policy
        $this->authorize('viewAny', User::class);

        $user = Auth::user()->load('role');

        if (optional($user->role)->name === 'Admin') {
            $staffs = User::with('role', 'department')->paginate(20);
        } elseif (optional($user->role)->name === 'Manager') {
            $staffs = User::with('role', 'department')
                ->where('department_id', $user->department_id)
                ->paginate(20);
        } else {
            abort(403); // Extra safety
        }

        return view('staff.index', compact('staffs'));
    }
}

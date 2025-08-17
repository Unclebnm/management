<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Leave;
use App\Models\Suggestion;

class ManagerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ensure only Managers can access
        if ($user->role->name !== 'Manager') {
            abort(403, 'Unauthorized access');
        }

        // Fetch staff in manager's department (or all staff if company-wide)
        $staffs = User::where('department_id', $user->department_id)->get();

        // Count pending leaves
        $pendingLeavesCount = Leave::where('status', 'pending')
            ->whereIn('user_id', $staffs->pluck('id'))
            ->count();

        // Count pending suggestions
        $pendingSuggestionsCount = Suggestion::whereNull('reviewed_at')
            ->whereIn('user_id', $staffs->pluck('id'))
            ->count();

        // Total staff
        $totalStaff = $staffs->count();

        // Recent notifications for the manager
        $notifications = $user->notifications()->latest()->take(5)->get();

        return view('dashboard.manager', compact(
            'user',
            'staffs',
            'pendingLeavesCount',
            'pendingSuggestionsCount',
            'totalStaff',
            'notifications'
        ));
    }
}

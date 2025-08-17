<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Leave;
use App\Models\Suggestion;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        switch ($user->role->name) {

            case 'Manager':
                // Staff in manager's department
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

                // Recent notifications
                $notifications = $user->notifications()->latest()->take(5)->get();

                return view('dashboard.manager', compact(
                    'user',
                    'staffs',
                    'pendingLeavesCount',
                    'pendingSuggestionsCount',
                    'totalStaff',
                    'notifications'
                ));

            case 'Staff':
            default:
                // Staff dashboard data
                $remainingLeaves = $user->leave_entitlement ?? 0;
                $notifications = $user->notifications()->latest()->take(5)->get();

                return view('dashboard.staff', compact(
                    'user',
                    'remainingLeaves',
                    'notifications'
                ));
        }
    }
}


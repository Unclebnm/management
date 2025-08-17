<?php

namespace App\Http\Controllers;

use App\Notifications\LeaveRequestedNotification;
use App\Http\Requests\StoreLeaveRequest;
use App\Http\Requests\UpdateLeaveStatusRequest;
use App\Models\Leave;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{

public function review()
{
    $user = Auth::user()->load('role');

    // Only Manager or Admin can review
    if (!in_array(optional($user->role)->name, ['Manager', 'Admin'])) {
        abort(403, 'Unauthorized');
    }

    // Example: show only leaves for staff in manager's department
    $leaves = \App\Models\Leave::with('user')
        ->whereHas('user', function ($query) use ($user) {
            $query->where('department_id', $user->department_id);
        })
        ->latest()
        ->paginate(20);

    return view('leaves.review', compact('leaves'));
}

   public function index()
{
    $user = Auth::user();

    // Always eager-load related user and role to avoid N+1 queries
    if (optional($user->role)->name === 'Admin') {
        $leaves = Leave::with(['user.role'])
            ->latest()
            ->paginate(20);
    } elseif (optional($user->role)->name === 'Manager') {
        $leaves = Leave::with(['user.role'])
            ->whereHas('user', function ($query) use ($user) {
                $query->where('department_id', $user->department_id);
            })
            ->latest()
            ->paginate(20);
    } else {
        // Normal staff only sees their own leaves
        $leaves = Leave::with(['user.role'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(20);
    }

    return view('leaves.index', compact('leaves'));
}

    public function create()
    {
        return view('leaves.create');
    }

    public function store(StoreLeaveRequest $request)
    {
        $user = Auth::user();

        $days = now()->diffInDays($request->start_date, $request->end_date) + 1;

        $leave = Leave::create([
            'user_id' => $user->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'days' => $days,
            'type' => $request->type,
            'status' => 'pending',
            'reason' => $request->reason,
        ]);

        // Notify manager or admin here if needed...

        return redirect()->route('leaves.index')->with('success', 'Leave request submitted successfully.');
    }

    public function show(Leave $leave)
    {
        $this->authorize('view', $leave);
        return view('leaves.show', compact('leave'));
    }

    public function edit(Leave $leave)
    {
        $this->authorize('update', $leave);

        if ($leave->status !== 'pending') {
            return redirect()->route('leaves.index')->with('error', 'You cannot edit a leave request that is already processed.');
        }

        return view('leaves.edit', compact('leave'));
    }

    public function update(StoreLeaveRequest $request, Leave $leave)
    {
        $this->authorize('update', $leave);

        if ($leave->status !== 'pending') {
            return redirect()->route('leaves.index')->with('error', 'You cannot update a leave request that is already processed.');
        }

        $days = now()->diffInDays($request->start_date, $request->end_date) + 1;

        $leave->update([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'days' => $days,
            'type' => $request->type,
            'reason' => $request->reason,
        ]);

        return redirect()->route('leaves.index')->with('success', 'Leave request updated.');
    }

    public function approve(UpdateLeaveStatusRequest $request, Leave $leave)
    {
        $this->authorize('approve', $leave);

        $leave->update([
            'status' => $request->status,
            'manager_id' => Auth::id(),
            'approved_at' => now(),
        ]);

        // Update leave entitlement if approved
        if ($request->status === 'approved') {
            $entitlement = $leave->user->leaveEntitlements()->where('year', now()->year)->first();

            if ($entitlement) {
                $entitlement->used_days += $leave->days;
                $entitlement->remaining_days -= $leave->days;
                $entitlement->save();
            }
        }

        // Notify user about approval/rejection here...

        return redirect()->route('leaves.index')->with('success', 'Leave status updated.');
    }

    public function destroy(Leave $leave)
    {
        $this->authorize('delete', $leave);

        $leave->delete();

        return redirect()->route('leaves.index')->with('success', 'Leave request deleted.');
    }

 
}


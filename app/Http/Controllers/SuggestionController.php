<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSuggestionRequest;
use App\Models\Suggestion;
use Illuminate\Support\Facades\Auth;

class SuggestionController extends Controller
{

    public function updateStatus(Request $request, Suggestion $suggestion)
{
    $user = Auth::user();

    if (!in_array(optional($user->role)->name, ['Manager', 'Admin'])) {
        abort(403, 'Unauthorized');
    }

    $request->validate([
        'status' => 'required|in:new,reviewed,implemented,rejected',
    ]);

    $suggestion->update([
        'status' => $request->status,
    ]);

    return redirect()->route('suggestions.reviewAll')
        ->with('success', 'Suggestion status updated successfully.');
}

// Show all suggestions for the manager
public function reviewAll()
{
    $user = Auth::user();

    if (!in_array(optional($user->role)->name, ['Manager', 'Admin'])) {
        abort(403, 'Unauthorized');
    }

    $suggestions = Suggestion::with('user')->paginate(10);

    return view('suggestions.review', compact('suggestions'));
}

public function reviewOne(Suggestion $suggestion)
{
    $user = Auth::user();

    if (!in_array(optional($user->role)->name, ['Manager', 'Admin'])) {
        abort(403, 'Unauthorized');
    }

    return view('suggestions.review-one', compact('suggestion'));
}


public function updateReview(\Illuminate\Http\Request $request, Suggestion $suggestion)
{
    $user = Auth::user();

    if (!in_array(optional($user->role)->name, ['Manager', 'Admin'])) {
        abort(403, 'Unauthorized');
    }

    $request->validate([
        'status' => 'required|in:approved,rejected',
        'review_comment' => 'nullable|string|max:500',
    ]);

    $suggestion->update([
        'status' => $request->status,
        'review_comment' => $request->review_comment,
    ]);

    return redirect()->route('suggestions.index')->with('success', 'Suggestion reviewed successfully.');
}

    public function index()
{
    $user = Auth::user()->load('role', 'department');

    if (optional($user->role)->name === 'Manager') {
        $suggestions = Suggestion::with(['user.role', 'user.department'])
            ->whereHas('user', function($query) use ($user) {
                $query->where('department_id', $user->department_id);
            })
            ->latest()
            ->paginate(20);
    } else {
        $suggestions = Suggestion::with(['user.role', 'user.department'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(20);
    }

    return view('suggestions.index', compact('suggestions'));
}


    public function create()
    {
        return view('suggestions.create');
    }

    public function store(StoreSuggestionRequest $request)
    {
        $suggestion = Suggestion::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'body' => $request->body,
            'is_private' => $request->is_private,
            'status' => 'new',
        ]);

        return redirect()->route('suggestions.index')->with('success', 'Suggestion submitted.');
    }

    public function show(Suggestion $suggestion)
    {
        $user = Auth::user();

        if ($suggestion->is_private && !in_array($user->role->name, ['Manager', 'Admin']) && $suggestion->user_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        return view('suggestions.show', compact('suggestion'));
    }
}
 

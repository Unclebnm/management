<?php

use App\Http\Controllers\ManagerDashboardController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\SuggestionController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');


// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';


Route::middleware(['auth'])->group(function () {
    Route::resource('leaves', LeaveController::class);
    Route::post('leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');

    Route::resource('suggestions', SuggestionController::class);

    Route::resource('staff', StaffController::class);
});
 
// Staff routes
Route::middleware(['auth'])->group(function () {
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/create', [LeaveController::class, 'create'])->name('leaves.create');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');
    
    Route::get('/suggestions', [SuggestionController::class, 'index'])->name('suggestions.index');
    Route::get('/suggestions/create', [SuggestionController::class, 'create'])->name('suggestions.create');
    Route::post('/suggestions', [SuggestionController::class, 'store'])->name('suggestions.store');
});

// Manager/Admin routes
Route::middleware(['auth', 'can:manage-leaves'])->group(function () {
    Route::get('/manager/leaves', [LeaveController::class, 'managerIndex'])->name('manager.leaves.index');
    Route::post('/manager/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('manager.leaves.approve');
    Route::post('/manager/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('manager.leaves.reject');

    Route::get('/manager/suggestions', [SuggestionController::class, 'managerIndex'])->name('manager.suggestions.index');

    Route::get('/dashboard/manager', [ManagerDashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('manager.dashboard');
    
    // Manager reviews all suggestions
Route::get('/suggestions/review', [SuggestionController::class, 'reviewAll'])
    ->name('suggestions.reviewAll');

// view a single suggestion (requires param)
Route::get('/suggestions/{suggestion}/review', [SuggestionController::class,'reviewOne'])
    ->name('suggestions.reviewOne');

Route::get('/leaves/review', [LeaveController::class,'review'])->name('leaves.review');



Route::resource('staff', StaffController::class);

    Route::middleware(['auth', 'role:Manager,Admin'])->group(function() {
    Route::get('/leaves/review', [LeaveController::class, 'review'])->name('leaves.review');
    Route::post('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
});

});



Route::middleware(['auth'])->group(function () {
    Route::get('/suggestions/{suggestion}/review', [SuggestionController::class, 'review'])
        ->name('suggestions.review');

    Route::post('/suggestions/{suggestion}/review', [SuggestionController::class, 'updateReview'])
        ->name('suggestions.review.update');
});
// to update suggestion status
Route::patch('/suggestions/{suggestion}/status', [SuggestionController::class,'updateStatus'])
    ->name('suggestions.updateStatus');

<x-layouts.app :title="__('Manager Dashboard')">

    <div class="p-6 flex flex-col gap-6">

        <!-- Greeting -->
        <div class="text-2xl font-bold text-gray-800 dark:text-white">
            Welcome, {{ auth()->user()->name }} (Manager)
        </div>

        <!-- Quick Action Cards -->
        <div class="grid gap-6 md:grid-cols-3 mt-4">

            <!-- Staff Management -->
            <a href="{{ route('staff.index') }}"
               class="p-6 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg flex flex-col items-center justify-center transition">
                <svg class="h-12 w-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5.121 17.804A9 9 0 1119 6.176"/>
                </svg>
                <span class="font-semibold text-lg">Manage Staff</span>
            </a>

            <!-- Leave Approvals -->
            <a href="{{ route('leaves.review') }}"
               class="p-6 bg-green-600 hover:bg-green-700 text-white rounded-xl shadow-lg flex flex-col items-center justify-center transition">
                <svg class="h-12 w-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m2 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-semibold text-lg">Review Leaves</span>
            </a>

            
           <!-- Suggestions Review -->
<a href="{{ route('suggestions.reviewAll') }}"
   class="p-6 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl shadow-lg flex flex-col items-center justify-center transition">
    <svg class="h-12 w-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M8 10h.01M12 10h.01M16 10h.01M21 16v-5a2 2 0 00-2-2H5a2 2 0 00-2 2v5m16 0H5m16 0v5a2 2 0 01-2 2H7a2 2 0 01-2-2v-5"/>
    </svg>
    <span class="font-semibold text-lg">Suggestions Review</span>
</a>


        </div>

        <!-- Staff Stats / Quick Info -->
        <div class="grid gap-6 md:grid-cols-3 mt-6">

            <!-- Total Staff -->
            <div class="p-6 bg-yellow-500 hover:bg-yellow-600 text-white rounded-xl shadow-lg transition">
                <div class="text-xl font-bold">Total Staff</div>
                <div class="text-3xl mt-2">{{ \App\Models\User::count() }}</div>
            </div>

            <!-- Pending Leaves -->
            <div class="p-6 bg-red-500 hover:bg-red-600 text-white rounded-xl shadow-lg transition">
                <div class="text-xl font-bold">Pending Leaves</div>
                <div class="text-3xl mt-2">{{ \App\Models\Leave::where('status','pending')->count() }}</div>
            </div>

            <!-- Suggestions Awaiting Review -->
            <div class="p-6 bg-indigo-500 hover:bg-indigo-600 text-white rounded-xl shadow-lg transition">
                <div class="text-xl font-bold">Pending Suggestions</div>
                <div class="text-3xl mt-2">{{ \App\Models\Suggestion::whereNull('reviewed_at')->count() }}</div>
            </div>

        </div>

        <!-- Recent Notifications -->
        <div class="p-6 bg-gray-200 dark:bg-gray-700 rounded-xl shadow-lg mt-6">
            <div class="text-xl font-bold text-gray-800 dark:text-white">Notifications</div>
            <ul class="mt-4 space-y-2">
                @forelse(auth()->user()->notifications()->latest()->take(5)->get() as $notification)
                    <li class="text-gray-700 dark:text-gray-200">{{ $notification->data['message'] ?? 'No message' }}</li>
                @empty
                    <li class="text-gray-500 dark:text-gray-400">No notifications yet.</li>
                @endforelse
            </ul>
        </div>

    </div>

</x-layouts.app>


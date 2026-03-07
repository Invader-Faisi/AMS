<x-app-layout>
    <div class="py-6">
        <div class="container mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Header -->
            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-800 rounded-xl shadow-lg p-6">
                <div class="flex flex-col">
                    <div class="font-bold text-2xl text-white">{{ strtoupper(Auth::user()->name) }}</div>
                    <div class="text-indigo-200 text-sm mt-1">Role: {{ strtoupper(Auth::user()->roles->first()?->name ?? 'STUDENT') }}</div>
                </div>
                <p class="text-indigo-100 text-sm mt-4">{{ now()->format('l, F j, Y') }}</p>
            </div>

            <!-- Leave Form -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-calendar-day text-indigo-600 mr-2"></i>Leave Application
                </h3>
                <!-- Form -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <form method="POST" action="{{ route('leave.store') }}" class="space-y-6">
                        @csrf

                        <!-- Date Range -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="from_date" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar-start text-indigo-500 mr-1"></i>From Date <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="date"
                                    id="from_date"
                                    name="from_date"
                                    value="{{ old('from_date') }}"
                                    min="{{ now()->format('Y-m-d') }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('from_date') border-red-500 @enderror"
                                    required
                                >
                                @error('from_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="to_date" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar-end text-indigo-500 mr-1"></i>To Date <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="date"
                                    id="to_date"
                                    name="to_date"
                                    value="{{ old('to_date') }}"
                                    min="{{ old('from_date', now()->format('Y-m-d')) }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('to_date') border-red-500 @enderror"
                                    required
                                >
                                @error('to_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <!-- Reason -->
                        <div>
                            <label for="reason" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-edit text-indigo-500 mr-1"></i>Reason <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="reason"
                                name="reason"
                                rows="4"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('reason') border-red-500 @enderror"
                                placeholder="Please provide detailed reason for your leave request (minimum 10 characters)..."
                                required
                            >{{ old('reason') }}</textarea>
                            <p class="mt-1 text-xs text-gray-500">Min: 10 characters | Max: 500 characters</p>
                            @error('reason')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Info Box -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <p class="text-sm text-blue-700 flex items-start">
                                <i class="fas fa-info-circle mr-2 mt-0.5"></i>
                                <span>Your request will be sent to the admin for approval. You will be notified once it's reviewed.</span>
                            </p>
                        </div>

                        <!-- Submit -->
                        <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-200">
                            <a href="{{ route('leave.create') }}" class="px-6 py-2 text-gray-600 hover:text-gray-900 font-medium">
                                Cancel
                            </a>
                            <button type="submit" class="bg-indigo-600 text-white px-8 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition-colors shadow-lg">
                                <i class="fas fa-paper-plane mr-2"></i>Submit Request
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-yellow-50 rounded-xl p-4 border border-yellow-200 text-center">
                    <p class="text-3xl font-bold text-yellow-700">{{ $stats['pending'] }}</p>
                    <p class="text-xs text-yellow-600 uppercase">Pending</p>
                </div>
                <div class="bg-green-50 rounded-xl p-4 border border-green-200 text-center">
                    <p class="text-3xl font-bold text-green-700">{{ $stats['approved'] }}</p>
                    <p class="text-xs text-green-600 uppercase">Approved</p>
                </div>
                <div class="bg-red-50 rounded-xl p-4 border border-red-200 text-center">
                    <p class="text-3xl font-bold text-red-700">{{ $stats['rejected'] }}</p>
                    <p class="text-xs text-red-600 uppercase">Rejected</p>
                </div>
                <div class="bg-blue-50 rounded-xl p-4 border border-blue-200 text-center">
                    <p class="text-3xl font-bold text-blue-700">{{ $stats['total'] }}</p>
                    <p class="text-xs text-blue-600 uppercase">Total</p>
                </div>
            </div>

            <!-- Leave Requests List -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-list-alt text-indigo-600 mr-2"></i>My Leave Requests
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Dates</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Reason</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">Status</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Applied On</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse($leaves as $leave)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">
                                        {{ \Carbon\Carbon::parse($leave->from_date)->format('M d, Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        to {{ \Carbon\Carbon::parse($leave->to_date)->format('M d, Y') }}
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="text-sm text-gray-600 truncate max-w-xs" title="{{ $leave->reason }}">
                                        {{ Str::limit($leave->reason, 40) }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($leave->status === 'pending')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <i class="fas fa-clock mr-1.5"></i>Pending
                                            </span>
                                    @elseif($leave->status === 'approved')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check mr-1.5"></i>Approved
                                            </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <i class="fas fa-times mr-1.5"></i>Rejected
                                            </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-gray-500 text-sm">
                                    {{ $leave->created_at->format('M d, Y') }}
                                </td>
                            </tr>

                            <!-- Admin Comment (if exists) -->
                            @if($leave->comment)
                                <tr class="bg-gray-50">
                                    <td colspan="6" class="px-4 py-2">
                                        <div class="flex items-start gap-2 text-sm">
                                            <i class="fas fa-comment-alt text-gray-400 mt-0.5"></i>
                                            <div>
                                                <span class="font-medium text-gray-700">Admin Comment:</span>
                                                <span class="text-gray-600">{{ $leave->comment }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                                    <p>No leave requests found.</p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

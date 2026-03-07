<x-app-layout>
    <div class="py-6">
        <div class="container mx-auto sm:px-6 lg:px-8">
            <!-- Current Leave Status Card -->
            @if($currentLeave)
                <div class="bg-white rounded-xl shadow-sm border border-indigo-200 p-6 mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-indigo-800 flex items-center">
                            <i class="fas fa-calendar-check mr-2"></i> Current Leave
                        </h3>
                        <span class="px-3 py-1 rounded-full text-xs font-medium
                        {{ $currentLeave->status === 'approved' ? 'bg-green-100 text-green-800' :
                           ($currentLeave->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($currentLeave->status) }}
                    </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-indigo-50 rounded-lg p-4">
                            <p class="text-xs text-indigo-600 uppercase font-medium">From Date</p>
                            <p class="text-lg font-bold text-indigo-900">
                                {{ \Carbon\Carbon::parse($currentLeave->from_date)->format('d M Y') }}
                            </p>
                            <p class="text-xs text-indigo-500">{{ \Carbon\Carbon::parse($currentLeave->from_date)->format('l') }}</p>
                        </div>

                        <div class="bg-indigo-50 rounded-lg p-4">
                            <p class="text-xs text-indigo-600 uppercase font-medium">To Date</p>
                            <p class="text-lg font-bold text-indigo-900">
                                {{ \Carbon\Carbon::parse($currentLeave->to_date)->format('d M Y') }}
                            </p>
                            <p class="text-xs text-indigo-500">{{ \Carbon\Carbon::parse($currentLeave->to_date)->format('l') }}</p>
                        </div>

                        <div class="bg-indigo-50 rounded-lg p-4">
                            <p class="text-xs text-indigo-600 uppercase font-medium">Duration</p>
                            <p class="text-lg font-bold text-indigo-900">
                                {{ \Carbon\Carbon::parse($currentLeave->from_date)->diffInDays($currentLeave->to_date) + 1 }} Days
                            </p>
                            <p class="text-xs text-indigo-500">Including weekends</p>
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 uppercase font-medium mb-1">Reason</p>
                        <p class="text-sm text-gray-700">{{ $currentLeave->reason }}</p>
                    </div>

                    @if($currentLeave->admin_comment)
                        <div class="mt-3 p-3 bg-blue-50 rounded-lg border-l-4 border-blue-400">
                            <p class="text-xs text-blue-600 uppercase font-medium mb-1">Admin Comment</p>
                            <p class="text-sm text-blue-800">{{ $currentLeave->admin_comment }}</p>
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6 text-center">
                    <i class="fas fa-calendar-times text-4xl text-gray-300 mb-3"></i>
                    <h3 class="text-lg font-medium text-gray-700">No Active Leave</h3>
                    <p class="text-sm text-gray-500">You currently have no ongoing or upcoming approved leave.</p>
                </div>
            @endif

            <!-- Leaves Summary Section -->
            <div class="bg-white rounded-t-xl shadow-sm border-b border-gray-200 p-6">
                <h2 class="text-indigo-600 text-center font-bold text-3xl">Leaves Summary</h2>
            </div>

            <!-- Year Filter Bar -->
            <div class="bg-gray-50 border-x border-b border-gray-200 px-6 py-4">
                <form method="GET" action="{{ route('leave.show', $currentLeave) }}" class="flex items-center gap-4">
                    <label class="text-sm font-medium text-gray-700">
                        <i class="fas fa-calendar-alt mr-1"></i> Select Year:
                    </label>
                    <select name="year" class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @for($y = now()->year; $y >= now()->year - 5; $y--)
                            <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition-colors">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                </form>
            </div>

            <!-- Monthly Statistics -->
            <div class="bg-white border-x border-b border-gray-200 rounded-b-xl shadow-sm p-6">

                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

                    <!-- Total Leaves -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-blue-600 mb-1">Total Leaves</p>
                                <h3 class="text-4xl font-bold text-blue-700">{{ $totalLeaves }}</h3>
                                <p class="text-xs text-blue-500 mt-1">this year</p>
                            </div>
                            <div class="h-14 w-14 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-2xl text-blue-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Approved -->
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-6 border border-green-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-green-600 mb-1">Approved</p>
                                <h3 class="text-4xl font-bold text-green-700">{{ $approvedLeaves }}</h3>
                                <p class="text-xs text-green-500 mt-1">approved requests</p>
                            </div>
                            <div class="h-14 w-14 rounded-full bg-green-100 flex items-center justify-center">
                                <i class="fas fa-check-circle text-2xl text-green-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Pending -->
                    <div class="bg-gradient-to-br from-yellow-50 to-amber-50 rounded-xl p-6 border border-yellow-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-yellow-600 mb-1">Pending</p>
                                <h3 class="text-4xl font-bold text-yellow-700">{{ $pendingLeaves }}</h3>
                                <p class="text-xs text-yellow-500 mt-1">awaiting approval</p>
                            </div>
                            <div class="h-14 w-14 rounded-full bg-yellow-100 flex items-center justify-center">
                                <i class="fas fa-clock text-2xl text-yellow-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Rejected -->
                    <div class="bg-gradient-to-br from-red-50 to-rose-50 rounded-xl p-6 border border-red-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-red-600 mb-1">Rejected</p>
                                <h3 class="text-4xl font-bold text-red-700">{{ $rejectedLeaves }}</h3>
                                <p class="text-xs text-red-500 mt-1">declined requests</p>
                            </div>
                            <div class="h-14 w-14 rounded-full bg-red-100 flex items-center justify-center">
                                <i class="fas fa-times-circle text-2xl text-red-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Monthly Breakdown Table -->
                <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-bar text-indigo-600 mr-2"></i> Monthly Leave Summary ({{ $selectedYear }})
                </h4>

                <div class="overflow-x-auto border rounded-lg">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Month</th>
                            <th class="px-4 py-3 text-center">Total Leaves</th>
                            <th class="px-4 py-3 text-center">Approved</th>
                            <th class="px-4 py-3 text-center">Pending</th>
                            <th class="px-4 py-3 text-center">Rejected</th>
                            <th class="px-4 py-3 text-right">Total Days</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse($monthlyStats as $month => $stats)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-900">
                                    {{ \Carbon\Carbon::createFromDate($selectedYear, $month, 1)->format('F') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $stats['total'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="text-green-600 font-medium">{{ $stats['approved'] }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="text-yellow-600 font-medium">{{ $stats['pending'] }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="text-red-600 font-medium">{{ $stats['rejected'] }}</span>
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-gray-700">
                                    {{ $stats['days'] }} days
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                                    <p>No leave records found for {{ $selectedYear }}.</p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                        <tfoot class="bg-gray-50 font-semibold">
                        <tr>
                            <td class="px-4 py-3">Total</td>
                            <td class="px-4 py-3 text-center">{{ $totalLeaves }}</td>
                            <td class="px-4 py-3 text-center">{{ $approvedLeaves }}</td>
                            <td class="px-4 py-3 text-center">{{ $pendingLeaves }}</td>
                            <td class="px-4 py-3 text-center">{{ $rejectedLeaves }}</td>
                            <td class="px-4 py-3 text-right">{{ $totalLeaveDays }} days</td>
                        </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

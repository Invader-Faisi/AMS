<x-app-layout>
    <div class="py-6">
        <div class="container mx-auto sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="bg-white rounded-t-xl shadow-sm border-b border-gray-200 p-6">
                <h2 class="text-indigo-600 text-center font-bold text-3xl mb-2">
                    <i class="fas fa-chart-pie mr-2"></i>System-Wide Attendance Report
                </h2>
                <p class="text-center text-gray-500 text-sm">Comprehensive attendance analytics across all students</p>
            </div>

            <!-- Date Range Filter -->
            <div class="bg-gray-50 border-x border-b border-gray-200 px-6 py-4">
                <form method="GET" action="{{ route('attendance.report') }}" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-calendar-start mr-1"></i> From Date
                        </label>
                        <input
                            type="date"
                            name="from_date"
                            value="{{ $fromDate }}"
                            class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            required
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-calendar-end mr-1"></i> To Date
                        </label>
                        <input
                            type="date"
                            name="to_date"
                            value="{{ $toDate }}"
                            class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            required
                        >
                    </div>

                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg text-sm hover:bg-indigo-700 transition-colors shadow-sm">
                        <i class="fas fa-search mr-1"></i> Generate Report
                    </button>
                </form>
            </div>

            <!-- Report Summary Cards -->
            <div class="bg-white border-x border-gray-200 p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

                    <!-- Total Students -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-blue-600 mb-1">Total Students</p>
                                <h3 class="text-4xl font-bold text-blue-700">{{ $totalStudents }}</h3>
                                <p class="text-xs text-blue-500 mt-1">in selected period</p>
                            </div>
                            <div class="h-14 w-14 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-users text-2xl text-blue-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Total Present -->
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-6 border border-green-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-green-600 mb-1">Total Present</p>
                                <h3 class="text-4xl font-bold text-green-700">{{ $totalPresent }}</h3>
                                <p class="text-xs text-green-500 mt-1">
                                    {{ $totalWorkingDays > 0 ? round(($totalPresent / ($totalWorkingDays * $totalStudents)) * 100, 1) : 0 }}% avg attendance
                                </p>
                            </div>
                            <div class="h-14 w-14 rounded-full bg-green-100 flex items-center justify-center">
                                <i class="fas fa-check-circle text-2xl text-green-600"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="w-full bg-green-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full"
                                     style="width: {{ $totalWorkingDays > 0 ? min(100, ($totalPresent / ($totalWorkingDays * $totalStudents)) * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Absent -->
                    <div class="bg-gradient-to-br from-red-50 to-rose-50 rounded-xl p-6 border border-red-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-red-600 mb-1">Total Absent</p>
                                <h3 class="text-4xl font-bold text-red-700">{{ $totalAbsent }}</h3>
                                <p class="text-xs text-red-500 mt-1">unauthorized absences</p>
                            </div>
                            <div class="h-14 w-14 rounded-full bg-red-100 flex items-center justify-center">
                                <i class="fas fa-times-circle text-2xl text-red-600"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="w-full bg-red-200 rounded-full h-2">
                                <div class="bg-red-500 h-2 rounded-full"
                                     style="width: {{ $totalWorkingDays > 0 ? min(100, ($totalAbsent / ($totalWorkingDays * $totalStudents)) * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Leave -->
                    <div class="bg-gradient-to-br from-yellow-50 to-amber-50 rounded-xl p-6 border border-yellow-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-yellow-600 mb-1">Total Leave</p>
                                <h3 class="text-4xl font-bold text-yellow-700">{{ $totalLeave }}</h3>
                                <p class="text-xs text-yellow-500 mt-1">approved leave days</p>
                            </div>
                            <div class="h-14 w-14 rounded-full bg-yellow-100 flex items-center justify-center">
                                <i class="fas fa-calendar-check text-2xl text-yellow-600"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="w-full bg-yellow-200 rounded-full h-2">
                                <div class="bg-yellow-500 h-2 rounded-full"
                                     style="width: {{ $totalWorkingDays > 0 ? min(100, ($totalLeave / ($totalWorkingDays * $totalStudents)) * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Period Summary Bar -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-6">
                        <div class="text-center">
                            <p class="text-xs text-gray-500 uppercase">Date Range</p>
                            <p class="text-sm font-bold text-gray-800">
                                {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}
                            </p>
                        </div>
                        <div class="h-8 w-px bg-gray-300"></div>
                        <div class="text-center">
                            <p class="text-xs text-gray-500 uppercase">Working Days</p>
                            <p class="text-xl font-bold text-gray-800">{{ $totalWorkingDays }}</p>
                        </div>
                        <div class="h-8 w-px bg-gray-300"></div>
                        <div class="text-center">
                            <p class="text-xs text-gray-500 uppercase">Overall Attendance Rate</p>
                            <p class="text-xl font-bold {{ $overallRate >= 75 ? 'text-green-600' : ($overallRate >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                {{ round($overallRate, 1) }}%
                            </p>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        Report generated: {{ now()->format('d M Y H:i') }}
                    </div>
                </div>

                <!-- Daily Breakdown Chart -->
                <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-line text-indigo-600 mr-2"></i> Daily Attendance Trend
                </h4>

                <div class="overflow-x-auto border rounded-lg mb-8">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3 text-center">Day</th>
                            <th class="px-4 py-3 text-center text-green-700">Present</th>
                            <th class="px-4 py-3 text-center text-red-700">Absent</th>
                            <th class="px-4 py-3 text-center text-yellow-700">Leave</th>
                            <th class="px-4 py-3 text-center">Total</th>
                            <th class="px-4 py-3 text-right">Attendance %</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse($dailyStats as $date => $stats)
                            <tr class="hover:bg-gray-50 {{ \Carbon\Carbon::parse($date)->isWeekend() ? 'bg-gray-50' : '' }}">
                                <td class="px-4 py-3 font-medium">{{ \Carbon\Carbon::parse($date)->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="{{ \Carbon\Carbon::parse($date)->isWeekend() ? 'text-red-500 font-medium' : 'text-gray-500' }}">
                                        {{ \Carbon\Carbon::parse($date)->format('l') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ $stats['present'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        {{ $stats['absent'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        {{ $stats['leave'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center font-bold">{{ $stats['total'] }}</td>
                                <td class="px-4 py-3 text-right">
                                    @php
                                        $rate = $stats['total'] > 0 ? round(($stats['present'] / $stats['total']) * 100, 1) : 0;
                                    @endphp
                                    <span class="font-bold {{ $rate >= 75 ? 'text-green-600' : ($rate >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                        {{ $rate }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                                    <p>No data found for selected date range.</p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Student-wise Detailed Report -->
                <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-list-alt text-indigo-600 mr-2"></i> Student-wise Summary
                </h4>

                <div class="overflow-x-auto border rounded-lg">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Student</th>
                            <th class="px-4 py-3 text-center text-green-700">Present</th>
                            <th class="px-4 py-3 text-center text-red-700">Absent</th>
                            <th class="px-4 py-3 text-center text-yellow-700">Leave</th>
                            <th class="px-4 py-3 text-center">Total Days</th>
                            <th class="px-4 py-3 text-right">Attendance %</th>
                            <th class="px-4 py-3 text-center">Status</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse($studentStats as $student)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xs">
                                            {{ strtoupper(substr($student['name'], 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $student['name'] }}</p>
                                            <p class="text-xs text-gray-500">ID: {{ $student['user_id'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center font-medium text-green-700">{{ $student['present'] }}</td>
                                <td class="px-4 py-3 text-center font-medium text-red-700">{{ $student['absent'] }}</td>
                                <td class="px-4 py-3 text-center font-medium text-yellow-700">{{ $student['leave'] }}</td>
                                <td class="px-4 py-3 text-center font-bold">{{ $student['total'] }}</td>
                                <td class="px-4 py-3 text-right">
                                    <span class="font-bold {{ $student['rate'] >= 75 ? 'text-green-600' : ($student['rate'] >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                        {{ round($student['rate'], 1) }}%
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                        {{ $student['rate'] >= 75 ? 'bg-green-100 text-green-800' :
                                           ($student['rate'] >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $student['rate'] >= 75 ? 'Good' : ($student['rate'] >= 50 ? 'Average' : 'Poor') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                                    <p>No student records found.</p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination for student list -->
                <div class="mt-4">
                    {{ $studentStats->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

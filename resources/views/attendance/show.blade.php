<x-app-layout>
    <div class="py-6">
        <div class="container mx-auto sm:px-6 lg:px-8">
            <!-- Student Info Header -->
            <div class="bg-white rounded-t-xl shadow-sm border-b border-gray-200 p-6">
                <h2 class="bg-white text-indigo-600 text-center font-bold text-3xl">Attendance Summary</h2>
                <div class="flex items-center gap-4">
                    <div class="h-16 w-16 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-md">
                        {{ strtoupper(substr($attendance->student->name, 0, 2)) }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $attendance->student->name }}</h1>
                        <div class="flex items-center gap-4 mt-1 text-sm text-gray-500">
                            <span><i class="fas fa-id-card mr-1"></i> User ID: <strong class="text-gray-700">{{ $attendance->user_id }}</strong></span>
                            <span><i class="fas fa-envelope mr-1"></i> {{ $attendance->student->email }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Month Filter Bar -->
            <div class="bg-gray-50 border-x border-b border-gray-200 px-6 py-4">
                <form method="GET" action="{{ route('attendance.show', $attendance) }}" class="flex items-center gap-4">
                    <label class="text-sm font-medium text-gray-700">
                        <i class="fas fa-calendar-alt mr-1"></i> Select Month:
                    </label>
                    <input
                        type="month"
                        name="month"
                        value="{{ $selectedMonth }}"
                        class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition-colors">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                    @if(request('month'))
                        <a href="{{ route('attendance.show', $attendance) }}" class="text-gray-500 hover:text-gray-700 text-sm underline">
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            <!-- Statistics Cards -->
            <div class="bg-white border-x border-b border-gray-200 rounded-b-xl shadow-sm p-6">

                <!-- Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                    <!-- Present Card -->
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-6 border border-green-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-green-600 mb-1">Present Days</p>
                                <h3 class="text-4xl font-bold text-green-700">{{ $stats['present'] }}</h3>
                                <p class="text-xs text-green-500 mt-1">out of {{ $totalDays }} working days</p>
                            </div>
                            <div class="h-14 w-14 rounded-full bg-green-100 flex items-center justify-center">
                                <i class="fas fa-check-circle text-2xl text-green-600"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="w-full bg-green-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: {{ $totalDays > 0 ? ($stats['present'] / $totalDays * 100) : 0 }}%"></div>
                            </div>
                            <p class="text-xs text-green-600 mt-1 text-right">
                                {{ $totalDays > 0 ? round($stats['present'] / $totalDays * 100, 1) : 0 }}%
                            </p>
                        </div>
                    </div>

                    <!-- Absent Card -->
                    <div class="bg-gradient-to-br from-red-50 to-rose-50 rounded-xl p-6 border border-red-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-red-600 mb-1">Absent Days</p>
                                <h3 class="text-4xl font-bold text-red-700">{{ $stats['absent'] }}</h3>
                                <p class="text-xs text-red-500 mt-1">unauthorized absences</p>
                            </div>
                            <div class="h-14 w-14 rounded-full bg-red-100 flex items-center justify-center">
                                <i class="fas fa-times-circle text-2xl text-red-600"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="w-full bg-red-200 rounded-full h-2">
                                <div class="bg-red-500 h-2 rounded-full" style="width: {{ $totalDays > 0 ? ($stats['absent'] / $totalDays * 100) : 0 }}%"></div>
                            </div>
                            <p class="text-xs text-red-600 mt-1 text-right">
                                {{ $totalDays > 0 ? round($stats['absent'] / $totalDays * 100, 1) : 0 }}%
                            </p>
                        </div>
                    </div>

                    <!-- Leave Card -->
                    <div class="bg-gradient-to-br from-yellow-50 to-amber-50 rounded-xl p-6 border border-yellow-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-yellow-600 mb-1">Leave Days</p>
                                <h3 class="text-4xl font-bold text-yellow-700">{{ $stats['leave'] }}</h3>
                                <p class="text-xs text-yellow-500 mt-1">approved leaves</p>
                            </div>
                            <div class="h-14 w-14 rounded-full bg-yellow-100 flex items-center justify-center">
                                <i class="fas fa-clock text-2xl text-yellow-600"></i>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="w-full bg-yellow-200 rounded-full h-2">
                                <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $totalDays > 0 ? ($stats['leave'] / $totalDays * 100) : 0 }}%"></div>
                            </div>
                            <p class="text-xs text-yellow-600 mt-1 text-right">
                                {{ $totalDays > 0 ? round($stats['leave'] / $totalDays * 100, 1) : 0 }}%
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Summary Bar -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-6">
                        <div class="text-center">
                            <p class="text-xs text-gray-500 uppercase">Total Days</p>
                            <p class="text-xl font-bold text-gray-800">{{ $totalDays }}</p>
                        </div>
                        <div class="h-8 w-px bg-gray-300"></div>
                        <div class="text-center">
                            <p class="text-xs text-gray-500 uppercase">Attendance Rate</p>
                            <p class="text-xl font-bold {{ $attendanceRate >= 75 ? 'text-green-600' : ($attendanceRate >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                {{ round($attendanceRate, 1) }}%
                            </p>
                        </div>
                        <div class="h-8 w-px bg-gray-300"></div>
                        <div class="text-center">
                            <p class="text-xs text-gray-500 uppercase">Status</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $attendanceRate >= 75 ? 'bg-green-100 text-green-800' : ($attendanceRate >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $attendanceRate >= 75 ? 'Good' : ($attendanceRate >= 50 ? 'Average' : 'Poor') }}
                            </span>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">
                        <i class="far fa-calendar mr-1"></i>
                        {{ \Carbon\Carbon::parse($selectedMonth)->format('F Y') }}
                    </div>
                </div>

                <!-- Daily Attendance Table -->
                <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-list-alt text-indigo-600 mr-2"></i> Daily Attendance Records
                </h4>

                <div class="overflow-x-auto border rounded-lg">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Day</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse($attendances as $attendance)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ \Carbon\Carbon::parse($attendance->date)->format('l') }}</td>
                                <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                            {{ $attendance->status == 'present' ? 'bg-green-100 text-green-800' :
                                               ($attendance->status == 'absent' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            <i class="fas {{ $attendance->status == 'present' ? 'fa-check' : ($attendance->status == 'absent' ? 'fa-times' : 'fa-clock') }} mr-1"></i>
                                            {{ ucfirst($attendance->status) }}
                                        </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                                    <p>No attendance records found for this month.</p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $attendances->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

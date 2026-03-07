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

            <!-- Today's Status Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-calendar-day text-indigo-600 mr-2"></i>Today's Attendance
                </h3>

                @if($todayAttendance)
                    <!-- Already Marked -->
                    <div class="bg-gray-50 rounded-lg p-8 text-center border-2 border-gray-200">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full
                            {{ $todayAttendance->status === 'present' ? 'bg-green-100' : 'bg-red-100' }} mb-4">
                            <i class="fas {{ $todayAttendance->status === 'present' ? 'fa-check text-green-600' : 'fa-times text-red-600' }} text-3xl"></i>
                        </div>

                        <h4 class="text-xl font-bold text-gray-900 mb-2">
                            Attendance Already Marked
                        </h4>

                        <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium mb-4
                            {{ $todayAttendance->status === 'present' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            <i class="fas {{ $todayAttendance->status === 'present' ? 'fa-check-circle' : 'fa-times-circle' }} mr-2"></i>
                            {{ ucfirst($todayAttendance->status) }}
                        </div>

                        <p class="text-gray-500 text-sm">
                            Marked at: {{ $todayAttendance->created_at->format('h:i A') }}
                        </p>

                        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <p class="text-yellow-700 text-sm flex items-center justify-center">
                                <i class="fas fa-lock mr-2"></i>
                                You cannot modify or delete today's attendance.
                            </p>
                        </div>
                    </div>
                @else
                    <!-- Mark Attendance Form -->
                    <form method="POST" action="{{ route('attendance.mark-student-attendance') }}" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Present Option -->
                            <label class="relative cursor-pointer">
                                <input type="radio" name="status" value="present" class="peer sr-only" required>
                                <div class="p-6 rounded-xl border-2 border-gray-200 bg-white hover:border-green-400 hover:bg-green-50 peer-checked:border-green-500 peer-checked:bg-green-100 transition-all text-center">
                                    <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-green-100 flex items-center justify-center peer-checked:bg-green-200">
                                        <i class="fas fa-check text-2xl text-green-600"></i>
                                    </div>
                                    <h4 class="font-bold text-gray-900">Present</h4>
                                    <p class="text-sm text-gray-500 mt-1">Student is Present</p>
                                </div>
                            </label>

                            <!-- Leave Option -->
                            <label class="relative cursor-pointer">
                                <input type="radio" name="status" value="leave" class="peer sr-only">
                                <div class="p-6 rounded-xl border-2 border-gray-200 bg-white hover:border-yellow-400 hover:bg-yellow-50 peer-checked:border-yellow-500 peer-checked:bg-yellow-100 transition-all text-center">
                                    <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-yellow-100 flex items-center justify-center peer-checked:bg-yellow-200">
                                        <i class="fas fa-arrow-up text-2xl text-yellow-600"></i>
                                    </div>
                                    <h4 class="font-bold text-gray-900">Leave</h4>
                                    <p class="text-sm text-gray-500 mt-1">Student on Leave</p>
                                </div>
                            </label>

                            <!-- Absent Option -->
                            <label class="relative cursor-pointer">
                                <input type="radio" name="status" value="absent" class="peer sr-only">
                                <div class="p-6 rounded-xl border-2 border-gray-200 bg-white hover:border-red-400 hover:bg-red-50 peer-checked:border-red-500 peer-checked:bg-red-100 transition-all text-center">
                                    <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-red-100 flex items-center justify-center peer-checked:bg-red-200">
                                        <i class="fas fa-times text-2xl text-red-600"></i>
                                    </div>
                                    <h4 class="font-bold text-gray-900">Absent</h4>
                                    <p class="text-sm text-gray-500 mt-1">Student is absent</p>
                                </div>
                            </label>
                        </div>

                        @error('status')
                        <p class="text-red-600 text-sm text-center">{{ $message }}</p>
                        @enderror

                        <!-- Submit -->
                        <div class="text-center">
                            <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition-colors shadow-lg">
                                <i class="fas fa-save mr-2"></i>Mark Attendance
                            </button>
                            <p class="text-xs text-gray-500 mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                You can only mark attendance once per day. This action cannot be undone.
                            </p>
                        </div>
                    </form>
                @endif
            </div>

            <!-- Monthly Statistics -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-pie text-indigo-600 mr-2"></i>This Month's Summary
                </h3>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-green-50 rounded-lg p-4 text-center border border-green-200">
                        <p class="text-2xl font-bold text-green-700">{{ $stats['present'] }}</p>
                        <p class="text-xs text-green-600 uppercase">Present</p>
                    </div>
                    <div class="bg-red-50 rounded-lg p-4 text-center border border-red-200">
                        <p class="text-2xl font-bold text-red-700">{{ $stats['absent'] }}</p>
                        <p class="text-xs text-red-600 uppercase">Absent</p>
                    </div>
                    <div class="bg-yellow-50 rounded-lg p-4 text-center border border-yellow-200">
                        <p class="text-2xl font-bold text-yellow-700">{{ $stats['leave'] }}</p>
                        <p class="text-xs text-yellow-600 uppercase">Leave</p>
                    </div>
                    <div class="bg-blue-50 rounded-lg p-4 text-center border border-blue-200">
                        <p class="text-2xl font-bold text-blue-700">{{ $stats['total'] }}</p>
                        <p class="text-xs text-blue-600 uppercase">Total Days</p>
                    </div>
                </div>
            </div>

            <!-- Recent History -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-history text-indigo-600 mr-2"></i>Recent Attendance History
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Marked At</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse($monthAttendances->take(10) as $attendance)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}</td>
                                <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                            {{ $attendance->status === 'present' ? 'bg-green-100 text-green-800' :
                                               ($attendance->status === 'absent' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst($attendance->status) }}
                                        </span>
                                </td>
                                <td class="px-4 py-3 text-gray-500">{{ $attendance->created_at->format('h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                                    <p>No attendance records this month.</p>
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

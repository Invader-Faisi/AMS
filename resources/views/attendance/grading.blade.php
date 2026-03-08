<x-app-layout>
    <div class="py-6">
        <div class="container mx-auto sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="bg-white rounded-t-xl shadow-sm border-b border-gray-200 p-6">
                <h2 class="text-indigo-600 text-center font-bold text-3xl mb-2">
                    <i class="fas fa-graduation-cap mr-2"></i>Attendance Grading System
                </h2>
                <p class="text-center text-gray-500 text-sm">Automatic grade assignment based on monthly attendance performance</p>
            </div>

            <!-- Grade Scale Reference -->
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border-x border-b border-gray-200 px-6 py-4">
                <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                    <i class="fas fa-info-circle text-indigo-600 mr-2"></i> Grade Scale Reference
                </h4>
                <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                    <i class="fas fa-info-circle text-indigo-600 mr-2"></i> Calculation formula : present / working days
                </h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white rounded-lg p-3 border-2 border-green-400 shadow-sm">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-2xl font-bold text-green-600">A</span>
                            <i class="fas fa-trophy text-green-500"></i>
                        </div>
                        <p class="text-xs text-gray-600">26+ Days Present</p>
                        <p class="text-xs text-green-600 font-medium">Excellent</p>
                    </div>
                    <div class="bg-white rounded-lg p-3 border-2 border-blue-400 shadow-sm">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-2xl font-bold text-blue-600">B</span>
                            <i class="fas fa-medal text-blue-500"></i>
                        </div>
                        <p class="text-xs text-gray-600">20-25 Days Present</p>
                        <p class="text-xs text-blue-600 font-medium">Good</p>
                    </div>
                    <div class="bg-white rounded-lg p-3 border-2 border-yellow-400 shadow-sm">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-2xl font-bold text-yellow-600">C</span>
                            <i class="fas fa-star text-yellow-500"></i>
                        </div>
                        <p class="text-xs text-gray-600">15-19 Days Present</p>
                        <p class="text-xs text-yellow-600 font-medium">Average</p>
                    </div>
                    <div class="bg-white rounded-lg p-3 border-2 border-red-400 shadow-sm">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-2xl font-bold text-red-600">D</span>
                            <i class="fas fa-exclamation-triangle text-red-500"></i>
                        </div>
                        <p class="text-xs text-gray-600">10-14 Days Present</p>
                        <p class="text-xs text-red-600 font-medium">Below Average</p>
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-3">
                    <i class="fas fa-bell mr-1"></i>
                    Students with less than 10 days present are marked as <strong class="text-red-600">F (Fail)</strong>
                </p>
            </div>

            <!-- Month/Year Filter -->
            <div class="bg-gray-50 border-x border-b border-gray-200 px-6 py-4">
                <form method="GET" action="{{ route('attendance.grading') }}" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-calendar mr-1"></i> Select Month
                        </label>
                        <input
                            type="month"
                            name="month"
                            value="{{ $selectedMonth }}"
                            class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-filter mr-1"></i> Filter by Grade
                        </label>
                        <select name="grade_filter" class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="all" {{ $gradeFilter === 'all' ? 'selected' : '' }}>All Grades</option>
                            <option value="A" {{ $gradeFilter === 'A' ? 'selected' : '' }}>Grade A (Excellent)</option>
                            <option value="B" {{ $gradeFilter === 'B' ? 'selected' : '' }}>Grade B (Good)</option>
                            <option value="C" {{ $gradeFilter === 'C' ? 'selected' : '' }}>Grade C (Average)</option>
                            <option value="D" {{ $gradeFilter === 'D' ? 'selected' : '' }}>Grade D (Below Average)</option>
                            <option value="F" {{ $gradeFilter === 'F' ? 'selected' : '' }}>Grade F (Fail)</option>
                        </select>
                    </div>

                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg text-sm hover:bg-indigo-700 transition-colors shadow-sm">
                        <i class="fas fa-search mr-1"></i> Generate Grades
                    </button>
                </form>
            </div>

            <!-- Grade Statistics Cards -->
            <div class="bg-white border-x border-gray-200 p-6">
                <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-8">

                    <!-- Total Students -->
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 text-center">
                        <p class="text-xs font-medium text-gray-600 mb-1">Total Students</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $totalStudents }}</h3>
                    </div>

                    <!-- Grade A -->
                    <div class="bg-green-50 rounded-xl p-4 border border-green-200 text-center">
                        <p class="text-xs font-medium text-green-600 mb-1">Grade A</p>
                        <h3 class="text-3xl font-bold text-green-700">{{ $gradeStats['A'] }}</h3>
                        <p class="text-xs text-green-500">{{ round(($gradeStats['A'] / max(1, $totalStudents)) * 100, 1) }}%</p>
                    </div>

                    <!-- Grade B -->
                    <div class="bg-blue-50 rounded-xl p-4 border border-blue-200 text-center">
                        <p class="text-xs font-medium text-blue-600 mb-1">Grade B</p>
                        <h3 class="text-3xl font-bold text-blue-700">{{ $gradeStats['B'] }}</h3>
                        <p class="text-xs text-blue-500">{{ round(($gradeStats['B'] / max(1, $totalStudents)) * 100, 1) }}%</p>
                    </div>

                    <!-- Grade C -->
                    <div class="bg-yellow-50 rounded-xl p-4 border border-yellow-200 text-center">
                        <p class="text-xs font-medium text-yellow-600 mb-1">Grade C</p>
                        <h3 class="text-3xl font-bold text-yellow-700">{{ $gradeStats['C'] }}</h3>
                        <p class="text-xs text-yellow-500">{{ round(($gradeStats['C'] / max(1, $totalStudents)) * 100, 1) }}%</p>
                    </div>

                    <!-- Grade D -->
                    <div class="bg-red-50 rounded-xl p-4 border border-red-200 text-center">
                        <p class="text-xs font-medium text-red-600 mb-1">Grade D</p>
                        <h3 class="text-3xl font-bold text-red-700">{{ $gradeStats['D'] }}</h3>
                        <p class="text-xs text-red-500">{{ round(($gradeStats['D'] / max(1, $totalStudents)) * 100, 1) }}%</p>
                    </div>

                    <!-- Grade F -->
                    <div class="bg-gray-100 rounded-xl p-4 border border-gray-300 text-center">
                        <p class="text-xs font-medium text-gray-600 mb-1">Grade F</p>
                        <h3 class="text-3xl font-bold text-gray-700">{{ $gradeStats['F'] }}</h3>
                        <p class="text-xs text-gray-500">{{ round(($gradeStats['F'] / max(1, $totalStudents)) * 100, 1) }}%</p>
                    </div>
                </div>

                <!-- Grade Distribution Chart Bar -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Grade Distribution</h4>
                    <div class="flex h-8 rounded-full overflow-hidden">
                        @php
                            $total = max(1, $totalStudents);
                            $aPct = ($gradeStats['A'] / $total) * 100;
                            $bPct = ($gradeStats['B'] / $total) * 100;
                            $cPct = ($gradeStats['C'] / $total) * 100;
                            $dPct = ($gradeStats['D'] / $total) * 100;
                            $fPct = ($gradeStats['F'] / $total) * 100;
                        @endphp
                        <div class="bg-green-500 h-full" style="width: {{ $aPct }}%" title="Grade A: {{ round($aPct, 1) }}%"></div>
                        <div class="bg-blue-500 h-full" style="width: {{ $bPct }}%" title="Grade B: {{ round($bPct, 1) }}%"></div>
                        <div class="bg-yellow-500 h-full" style="width: {{ $cPct }}%" title="Grade C: {{ round($cPct, 1) }}%"></div>
                        <div class="bg-red-500 h-full" style="width: {{ $dPct }}%" title="Grade D: {{ round($dPct, 1) }}%"></div>
                        <div class="bg-gray-400 h-full" style="width: {{ $fPct }}%" title="Grade F: {{ round($fPct, 1) }}%"></div>
                    </div>
                    <div class="flex justify-between text-xs text-gray-500 mt-2">
                        <span class="flex items-center"><span class="w-3 h-3 bg-green-500 rounded-full mr-1"></span> A</span>
                        <span class="flex items-center"><span class="w-3 h-3 bg-blue-500 rounded-full mr-1"></span> B</span>
                        <span class="flex items-center"><span class="w-3 h-3 bg-yellow-500 rounded-full mr-1"></span> C</span>
                        <span class="flex items-center"><span class="w-3 h-3 bg-red-500 rounded-full mr-1"></span> D</span>
                        <span class="flex items-center"><span class="w-3 h-3 bg-gray-400 rounded-full mr-1"></span> F</span>
                    </div>
                </div>

                <!-- Student Grades Table -->
                <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-list-ol text-indigo-600 mr-2"></i>
                    Student Grade Summary - {{ \Carbon\Carbon::parse($selectedMonth)->format('F Y') }}
                </h4>

                <div class="overflow-x-auto border rounded-lg">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Rank</th>
                            <th class="px-4 py-3">Student</th>
                            <th class="px-4 py-3 text-center">Present</th>
                            <th class="px-4 py-3 text-center">Absent</th>
                            <th class="px-4 py-3 text-center">Leave</th>
                            <th class="px-4 py-3 text-center">Working Days</th>
                            <th class="px-4 py-3 text-center">Month Days</th>
                            <th class="px-4 py-3 text-center">Attendance %</th>
                            <th class="px-4 py-3 text-center">Grade</th>
                            <th class="px-4 py-3 text-center">Status</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse($studentGrades as $index => $student)
                            <tr class="hover:bg-gray-50 {{ $student['grade'] === 'F' ? 'bg-red-50' : '' }}">
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full
                                        {{ $index < 3 ? 'bg-yellow-100 text-yellow-700 font-bold' : 'bg-gray-100 text-gray-600' }} text-xs">
                                        {{ $index + 1 }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm">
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
                                <td class="px-4 py-3 text-center font-bold text-gray-700">{{ $student['working_days'] }}</td>
                                <td class="px-4 py-3 text-center font-bold text-gray-700">{{ $student['total_days'] }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="font-bold {{ $student['attendance_rate'] >= 75 ? 'text-green-600' : ($student['attendance_rate'] >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                        {{ round($student['attendance_rate'], 1) }}%
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full text-lg font-bold
                                        {{ $student['grade'] === 'A' ? 'bg-green-100 text-green-700 border-2 border-green-400' :
                                           ($student['grade'] === 'B' ? 'bg-blue-100 text-blue-700 border-2 border-blue-400' :
                                           ($student['grade'] === 'C' ? 'bg-yellow-100 text-yellow-700 border-2 border-yellow-400' :
                                           ($student['grade'] === 'D' ? 'bg-red-100 text-red-700 border-2 border-red-400' :
                                           'bg-gray-200 text-gray-700 border-2 border-gray-400'))) }}">
                                        {{ $student['grade'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($student['grade'] === 'A')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-trophy mr-1"></i> Excellent
                                        </span>
                                    @elseif($student['grade'] === 'B')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="fas fa-thumbs-up mr-1"></i> Good
                                        </span>
                                    @elseif($student['grade'] === 'C')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-check mr-1"></i> Average
                                        </span>
                                    @elseif($student['grade'] === 'D')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-exclamation mr-1"></i> Below Avg
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-200 text-gray-800">
                                            <i class="fas fa-times mr-1"></i> Fail
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                                    <p>No student records found for {{ \Carbon\Carbon::parse($selectedMonth)->format('F Y') }}.</p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $studentGrades->links() }}
                </div>

                <!-- Class Performance Summary -->
                <div class="mt-8 bg-indigo-50 rounded-xl p-6 border border-indigo-200">
                    <h4 class="text-lg font-semibold text-indigo-800 mb-4 flex items-center">
                        <i class="fas fa-chart-bar text-indigo-600 mr-2"></i> Class Performance Analysis
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <p class="text-sm text-gray-600 mb-1">Class Average Attendance</p>
                            <p class="text-3xl font-bold text-indigo-700">{{ round($classAverage, 1) }}%</p>
                            <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-indigo-500 h-2 rounded-full" style="width: {{ min(100, $classAverage) }}%"></div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <p class="text-sm text-gray-600 mb-1">Top Performers (Grade A)</p>
                            <p class="text-3xl font-bold text-green-700">{{ $gradeStats['A'] }} <span class="text-sm font-normal text-gray-500">students</span></p>
                            <p class="text-xs text-gray-500 mt-1">{{ round(($gradeStats['A'] / max(1, $totalStudents)) * 100, 1) }}% of class</p>
                        </div>
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <p class="text-sm text-gray-600 mb-1">Needs Attention (Grade D & F)</p>
                            <p class="text-3xl font-bold text-red-700">{{ $gradeStats['D'] + $gradeStats['F'] }} <span class="text-sm font-normal text-gray-500">students</span></p>
                            <p class="text-xs text-gray-500 mt-1">{{ round((($gradeStats['D'] + $gradeStats['F']) / max(1, $totalStudents)) * 100, 1) }}% of class</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

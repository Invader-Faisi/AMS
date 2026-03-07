<?php

namespace App\Repositories;

use App\Interfaces\AttendanceInterface;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Pagination\LengthAwarePaginator;

class AttendanceRepo implements AttendanceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getAttendances(?string $search = null): LengthAwarePaginator
    {
        return Attendance::with('student')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('student', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('date', 'like', "%{$search}%")->orWhere('status', 'like', "%{$search}%");
            })->orderBy('date', 'desc')->paginate(10)->withQueryString();
    }

    public function markStudentAttendance(Attendance $attendance): bool
    {
        return $attendance->save();
    }

    public function getStudentAttendance(Attendance $attendance, Carbon $start, Carbon $end): array
    {
        $query = Attendance::where('user_id', $attendance->user_id)->whereDate('date', '>=', $start)->whereDate('date', '<=', $end);
        return [
            'attendances' => (clone $query)->orderBy('date', 'desc')->paginate(31),
            'present' => (clone $query)->where('status','present')->count(),
            'absent' => (clone $query)->where('status', 'absent')->count(),
            'leave' => (clone $query)->where('status', 'leave')->count(),
            ];
    }

    public function deleteStudentAttendance(Attendance $attendance): ?bool
    {
        return $attendance->delete();
    }

    public function getAttendanceReport(\Illuminate\Http\Request $request, mixed $fromDate, mixed $toDate, mixed $status): array
    {
        $studentsQuery = User::query();

        if ($status !== 'all') {
            $studentsQuery->where('status', $status);
        }

        $students = $studentsQuery->get();
        $totalStudents = $students->count();

        $studentIds = $students->pluck('id');

        /*
        |--------------------------------------------------------------------------
        | Fetch Data Once (avoid N+1 queries)
        |--------------------------------------------------------------------------
        */

        $attendances = Attendance::whereBetween('date', [$fromDate, $toDate])
            ->whereIn('user_id', $studentIds)
            ->get()
            ->groupBy('date');

        $leaves = Leave::where('status', 'approved')
            ->whereIn('user_id', $studentIds)
            ->where(function ($query) use ($fromDate, $toDate) {
                $query->whereBetween('from_date', [$fromDate, $toDate])
                    ->orWhereBetween('to_date', [$fromDate, $toDate])
                    ->orWhere(function ($q) use ($fromDate, $toDate) {
                        $q->where('from_date', '<=', $fromDate)
                            ->where('to_date', '>=', $toDate);
                    });
            })
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Date Range
        |--------------------------------------------------------------------------
        */

        $dateRange = CarbonPeriod::create($fromDate, $toDate);

        $totalWorkingDays = 0;
        $totalPresent = 0;
        $totalAbsent = 0;
        $totalLeave = 0;

        $dailyStats = [];

        foreach ($dateRange as $date) {

            if ($date->isWeekend()) {
                continue;
            }

            $dateStr = $date->toDateString();
            $totalWorkingDays++;

            $dayAttendances = $attendances->get($dateStr, collect());

            $dayLeaves = $leaves->filter(function ($leave) use ($dateStr) {
                return $dateStr >= $leave->from_date && $dateStr <= $leave->to_date;
            });

            $present = $dayAttendances->where('status', 'present')->count();
            $absentMarked = $dayAttendances->where('status', 'absent')->count();
            $leave = $dayLeaves->count();

            $unmarked = $totalStudents - ($present + $absentMarked + $leave);

            $absent = $absentMarked + max(0, $unmarked);

            $dailyStats[$dateStr] = [
                'present' => $present,
                'absent' => $absent,
                'leave' => $leave,
                'total' => $totalStudents
            ];

            $totalPresent += $present;
            $totalAbsent += $absent;
            $totalLeave += $leave;
        }

        /*
        |--------------------------------------------------------------------------
        | Student Statistics
        |--------------------------------------------------------------------------
        */

        $studentStats = [];

        foreach ($students as $student) {

            $studentAttendances = Attendance::where('user_id', $student->id)
                ->whereBetween('date', [$fromDate, $toDate])
                ->get();

            $studentLeaves = Leave::where('user_id', $student->id)
                ->where('status', 'approved')
                ->where(function ($query) use ($fromDate, $toDate) {
                    $query->whereBetween('from_date', [$fromDate, $toDate])
                        ->orWhereBetween('to_date', [$fromDate, $toDate]);
                })
                ->get();

            $leaveDays = 0;

            foreach ($studentLeaves as $leave) {

                $leaveStart = Carbon::parse(max($leave->from_date, $fromDate));
                $leaveEnd = Carbon::parse(min($leave->to_date, $toDate));

                $leaveDays += $leaveStart->diffInDays($leaveEnd) + 1;
            }

            $present = $studentAttendances->where('status', 'present')->count();
            $absent = $studentAttendances->where('status', 'absent')->count();

            $expectedDays = $totalWorkingDays - $leaveDays;

            $actualPresent = min($present, $expectedDays);

            $totalMarked = $actualPresent + $absent;

            $unmarkedAbsent = max(0, $expectedDays - $totalMarked);

            $totalDays = $actualPresent + $absent + $unmarkedAbsent + $leaveDays;

            $rate = $expectedDays > 0 ? ($actualPresent / $expectedDays) * 100 : 0;

            $studentStats[] = [
                'user_id' => $student->id,
                'name' => $student->name,
                'present' => $actualPresent,
                'absent' => $absent + $unmarkedAbsent,
                'leave' => $leaveDays,
                'total' => $totalDays,
                'rate' => round($rate, 2)
            ];
        }

        usort($studentStats, fn($a, $b) => $b['rate'] <=> $a['rate']);

        /*
        |--------------------------------------------------------------------------
        | Overall Attendance Rate
        |--------------------------------------------------------------------------
        */

        $totalPossible = $totalWorkingDays * $totalStudents;

        $overallRate = $totalPossible > 0
            ? ($totalPresent / $totalPossible) * 100
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $page = $request->get('page', 1);
        $perPage = 20;

        $paginatedStats = new LengthAwarePaginator(
            array_slice($studentStats, ($page - 1) * $perPage, $perPage),
            count($studentStats),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return [
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'status' => $status,
            'totalStudents' => $totalStudents,
            'totalWorkingDays' => $totalWorkingDays,
            'totalPresent' => $totalPresent,
            'totalAbsent' => $totalAbsent,
            'totalLeave' => $totalLeave,
            'overallRate' => round($overallRate, 2),
            'dailyStats' => $dailyStats,
            'students' => $paginatedStats
        ];

    }

    public function getStudentGrading(\Illuminate\Http\Request $request, mixed $gradeFilter, Carbon $startOfMonth, Carbon $endOfMonth): array
    {
        /*
        |--------------------------------------------------------------------------
        | Calculate Working Days
        |--------------------------------------------------------------------------
        */

        $period = CarbonPeriod::create($startOfMonth, $endOfMonth)->toArray();

        $workingDays = collect($period)->reject(fn($date) => $date->isWeekend())->count();

        /*
        |--------------------------------------------------------------------------
        | Fetch Students
        |--------------------------------------------------------------------------
        */

        $students = User::all();
        $studentIds = $students->pluck('id');
        $totalStudents = $students->count();

        /*
        |--------------------------------------------------------------------------
        | Fetch Attendances Once
        |--------------------------------------------------------------------------
        */

        $attendances = Attendance::whereBetween('date', [$startOfMonth, $endOfMonth])
            ->whereIn('user_id', $studentIds)->get()->groupBy('user_id');

        /*
        |--------------------------------------------------------------------------
        | Fetch Leaves Once
        |--------------------------------------------------------------------------
        */

        $leaves = Leave::where('status', 'approved')
            ->whereIn('user_id', $studentIds)
            ->where(function ($query) use ($startOfMonth, $endOfMonth) {
                $query->whereBetween('from_date', [$startOfMonth, $endOfMonth])
                    ->orWhereBetween('to_date', [$startOfMonth, $endOfMonth])
                    ->orWhere(function ($q) use ($startOfMonth, $endOfMonth) {
                        $q->where('from_date', '<=', $startOfMonth)
                            ->where('to_date', '>=', $endOfMonth);
                    });
            })->get()->groupBy('user_id');

        /*
        |--------------------------------------------------------------------------
        | Calculate Student Grades
        |--------------------------------------------------------------------------
        */

        $studentGrades = [];
        $gradeStats = ['A'=>0,'B'=>0,'C'=>0,'D'=>0,'F'=>0];

        foreach ($students as $student) {

            $studentAttendances = $attendances->get($student->id, collect());
            $studentLeaves      = $leaves->get($student->id, collect());

            $leaveDays = 0;

            foreach ($studentLeaves as $leave) {

                $leaveStart = Carbon::parse(max($leave->from_date, $startOfMonth));
                $leaveEnd   = Carbon::parse(min($leave->to_date, $endOfMonth));

                $leavePeriod = CarbonPeriod::create($leaveStart, $leaveEnd);

                foreach ($leavePeriod as $date) {
                    if (!$date->isWeekend()) {
                        $leaveDays++;
                    }
                }
            }

            $present = $studentAttendances->where('status', 'present')->count();

            $absent = $studentAttendances->where('status', 'absent')->count();

            $effectiveWorkingDays = $workingDays - $leaveDays;

            $attendanceRate = $effectiveWorkingDays > 0 ? ($present / $effectiveWorkingDays) * 100 : 0;

            $grade = $this->calculateGrade($present);

            $studentData = [
                'user_id' => $student->id,
                'name' => $student->name,
                'present' => $present,
                'absent' => $absent,
                'leave' => $leaveDays,
                'working_days' => $effectiveWorkingDays,
                'attendance_rate' => round($attendanceRate,2),
                'grade' => $grade
            ];

            if ($gradeFilter === 'all' || $gradeFilter === $grade) {
                $studentGrades[] = $studentData;
            }

            $gradeStats[$grade]++;
        }

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        usort($studentGrades, function($a,$b){

            $order = ['A'=>5,'B'=>4,'C'=>3,'D'=>2,'F'=>1];

            if ($order[$a['grade']] !== $order[$b['grade']]) {
                return $order[$b['grade']] <=> $order[$a['grade']];
            }

            return $b['attendance_rate'] <=> $a['attendance_rate'];
        });

        /*
        |--------------------------------------------------------------------------
        | Class Average
        |--------------------------------------------------------------------------
        */

        $classAverage = count($studentGrades) ? collect($studentGrades)->avg('attendance_rate')  : 0;

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $page = $request->get('page',1);
        $perPage = 20;

        $paginatedGrades = new LengthAwarePaginator(
            array_slice($studentGrades, ($page-1)*$perPage, $perPage),
            count($studentGrades),
            $perPage,
            $page,
            [
                'path'=>$request->url(),
                'query'=>$request->query()
            ]
        );

        return [
            'gradeFilter'   => $gradeFilter,
            'totalStudents' => $totalStudents,
            'workingDays'   => $workingDays,
            'gradeStats'    => $gradeStats,
            'studentGrades' => $paginatedGrades,
            'classAverage'  => $classAverage
        ];
    }

    private function calculateGrade(int $presentDays): string
    {
        return match(true) {
            $presentDays >= 26 => 'A',
            $presentDays >= 20 => 'B',
            $presentDays >= 15 => 'C',
            $presentDays >= 10 => 'D',
            default => 'F'
        };
    }

    public function getStudentTodayAttendance(?\Illuminate\Contracts\Auth\Authenticatable $user, Carbon $today)
    {
        return Attendance::where('user_id', $user->id)->where('date', $today)->first();
    }

    public function getStudentMonthlyAttendance(?\Illuminate\Contracts\Auth\Authenticatable $user)
    {
        return Attendance::where('user_id', $user->id)->whereMonth('date', Carbon::now()->month)->whereYear('date', Carbon::now()->year)->orderBy('date', 'desc')->get();
    }

    public function markStudentTodayAttendance(Attendance $attendance): bool
    {
        return $attendance->save();
    }
}

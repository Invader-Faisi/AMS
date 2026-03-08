<?php

namespace App\Services;

use App\Interfaces\AttendanceInterface;
use App\Models\Attendance;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use Twilio\Rest\Client;

class AttendanceService
{
    public AttendanceInterface $attendanceInterface;

    public function __construct(AttendanceInterface $attendance)
    {
        $this->attendanceInterface = $attendance;
    }

    public function index(?string $search = null)
    {
        return  $this->attendanceInterface->getAttendances($search);

    }

    public function markAttendance(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required'],
            'date' => ['required', Rule::unique('attendances')->where(function ($query) use ($request) {
                return $query->where('user_id', $request->user_id);
            })],
            'status' => ['required'],
        ]);

        $attendance = new Attendance([
            'user_id' => $data['user_id'],
            'date' => $data['date'],
            'status' => $data['status'],
        ]);

        return $this->attendanceInterface->markStudentAttendance($attendance);
    }

    public function updateAttendance(Request $request, Attendance $attendance)
    {
        $data = $request->validate([
            'user_id' => ['required'],
            'date' => ['required'],
            'status' => ['required'],
        ]);

        $attendance['user_id'] = $data['user_id'];
        $attendance['date'] = $data['date'];
        $attendance['status'] = $data['status'];

        return $this->attendanceInterface->markStudentAttendance($attendance);

    }

    public function deleteAttendance(Attendance $attendance)
    {
        return $this->attendanceInterface->deleteStudentAttendance($attendance);
    }

    public function getAttendance(Request $request, Attendance $attendance): array
    {
        $month = $request->get('month', date('Y-m'));
        $start = \Carbon\Carbon::parse($month)->startOfMonth();
        $end = \Carbon\Carbon::parse($month)->endOfMonth();

        $response =  $this->attendanceInterface->getStudentAttendance($attendance, $start, $end);

        $attendances = $response['attendances'];
        $stats = array(
            'present' => $response['present'],
            'absent' => $response['absent'],
            'leave' => $response['leave'],
        );

        $totalDays = $response['present'] + $response['absent'] + $response['leave'];
        $attendanceRate = $totalDays > 0 ? ($response['present'] / $totalDays * 100) : 0;

        return [
            'attendances' => $attendances,
            'stats' => $stats,
            'totalDays' => $totalDays,
            'attendanceRate' => $attendanceRate,
            'month' => $month,
        ];

    }

    public function getReport(Request $request): array
    {
        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);
        $fromDate = $request->get('from_date', now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->get('to_date', now()->format('Y-m-d'));
        $status = $request->get('status', 'all');

        $studentQuery = $this->attendanceInterface->reportStudentQuery();
        $students = $studentQuery->role('student')->get();
        $totalStudents = $studentQuery->role('student')->count();
        $studentIds = $studentQuery->role('student')->pluck('id');

        $attendances = $this->attendanceInterface->reportAllStudentAttendanceQuery($studentIds,$fromDate,$toDate);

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

            $present = $dayAttendances->where('status', 'present')->count();
            $leave = $dayAttendances->where('status', 'leave')->count();
            $absent = $dayAttendances->where('status', 'absent')->count();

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

            $studentAttendances = $this->attendanceInterface->reportSingleStudentAttendanceQuery($student->id,$fromDate,$toDate);


            $present = $studentAttendances->where('status', 'present')->count();
            $absent = $studentAttendances->where('status', 'absent')->count();
            $leave = $studentAttendances->where('status', 'leave')->count();
            $expectedDays = $totalWorkingDays - $leave;

            $actualPresent = min($present, $expectedDays);

            $totalDays = $present + $absent + $leave;

            $rate = $expectedDays > 0 ? ($actualPresent / $expectedDays) * 100 : 0;

            $studentStats[] = [
                'user_id' => $student->id,
                'name' => $student->name,
                'present' => $present,
                'absent' => $absent,
                'leave' => $leave,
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

        $overallRate = $totalPossible > 0 ? ($totalPresent / $totalPossible) * 100 : 0;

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



    public function getGrading(Request $request)
    {
        $request->validate([
            'month' => 'nullable|date_format:Y-m',
            'grade_filter' => 'nullable|in:all,A,B,C,D,F'
        ]);

        $selectedMonth = $request->get('month', now()->format('Y-m'));
        $gradeFilter = $request->get('grade_filter', 'all');

        $startOfMonth = Carbon::parse($selectedMonth)->startOfMonth();
        $endOfMonth   = Carbon::parse($selectedMonth)->endOfMonth();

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

        $studentQuery = $this->attendanceInterface->reportStudentQuery();
        $students = $studentQuery->role('student')->get();
        $totalStudents = $studentQuery->role('student')->count();
        $studentIds = $studentQuery->role('student')->pluck('id');

        /*
        |--------------------------------------------------------------------------
        | Fetch Attendances Once
        |--------------------------------------------------------------------------
        */

        $attendances = $this->attendanceInterface->reportAllStudentGradingQuery($studentIds,$startOfMonth,$endOfMonth);

        /*
        |--------------------------------------------------------------------------
        | Calculate Student Grades
        |--------------------------------------------------------------------------
        */

        $studentGrades = [];
        $gradeStats = ['A'=>0,'B'=>0,'C'=>0,'D'=>0,'F'=>0];

        foreach ($students as $student) {

            $studentAttendances = $attendances->get($student->id, collect());

            $present = $studentAttendances->where('status', 'present')->count();

            $absent = $studentAttendances->where('status', 'absent')->count();

            $leave = $studentAttendances->where('status', 'leave')->count();

            $effectiveWorkingDays = $workingDays - $leave;

            $attendanceRate = $effectiveWorkingDays > 0 ? ($present / $effectiveWorkingDays) * 100 : 0;

            $grade = $this->calculateGrade($present);

            $studentData = [
                'user_id' => $student->id,
                'name' => $student->name,
                'present' => $present,
                'absent' => $absent,
                'leave' => $leave,
                'total_days' => $workingDays,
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
            'classAverage'  => $classAverage,
            'selectedMonth' => $selectedMonth,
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

    public function getStudentAttendanceForMarking(): array
    {
        $user = auth()->user();
        $today = Carbon::today();
        $todayAttendance = $this->attendanceInterface->getStudentTodayAttendance($user,$today);
        $monthlyAttendance = $this->attendanceInterface->getStudentMonthlyAttendance($user);
        $stats = [
           'present' => $monthlyAttendance->where('status', 'present')->count(),
            'absent' => $monthlyAttendance->where('status', 'absent')->count(),
            'leave' => $monthlyAttendance->where('status', 'leave')->count(),
            'total' => $monthlyAttendance->count()
        ] ;

        return [
            'todayAttendance' => $todayAttendance,
            'monthAttendances' => $monthlyAttendance,
            'stats' => $stats,
        ];

    }

    public function markStudentTodayAttendance(Request $request): string
    {
        $user = auth()->user();
        $data = $request->validate([
            'status' => 'required|in:present,leave,absent',
        ]);
        $attendance = new Attendance([
            'user_id' => $user->id,
            'date' => Carbon::today(),
            'status' => $data['status'],
        ]);
        $response = $this->attendanceInterface->markStudentTodayAttendance($attendance);
        if ($response) {
            $phone = '+923208822590';
            $msg = $user->name . ' has marked the attendance for today.';
            return $this->sendMessage($phone, $msg);
        }
        return $response;
    }

    public function sendMessage($phone, $msg): string
    {
        $twilioSid = config('services.twilio.sid');
        $twilioAuthToken = config('services.twilio.token');
        $twilioWhatsappNumber = 'whatsapp:' . config('services.twilio.whatsapp_number');

        $to = 'whatsapp:' . $phone;

        $client = new Client($twilioSid, $twilioAuthToken);

        try {
            $client->messages->create(
                $to,
                [
                    'from' => $twilioWhatsappNumber,
                    'body' => $msg
                ]
            );

            return "Attendance is marked and notification sent to: " . $phone;

        } catch (\Exception $e) {
            return "Task created but error sending message: " . $e->getMessage();
        }
    }

}

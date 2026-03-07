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

    public function getAttendance(Request $request, Attendance $attendance)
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

    public function getReport(Request $request)
    {
        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'status' => 'nullable|in:all,active,inactive'
        ]);

        $fromDate = $request->get('from_date', now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->get('to_date', now()->format('Y-m-d'));
        $status = $request->get('status', 'all');

        return $this->attendanceInterface->getAttendanceReport($request,$fromDate, $toDate, $status);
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

        $response = $this->attendanceInterface->getStudentGrading($request, $gradeFilter, $startOfMonth, $endOfMonth);

        $response['selectedMonth'] = $selectedMonth;

        return $response;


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

    public function markStudentTodayAttendance(Request $request)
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

    public function sendMessage($phone, $msg)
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

<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class AttendanceController extends Controller implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     */
    public AttendanceService $attendanceService;
    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('permission:view attendance', only: ['index', 'show']),
            new Middleware('permission:mark attendance', only: ['create', 'store']),
            new Middleware('permission:edit attendance', only: ['edit', 'update']),
            new Middleware('permission:view grading', only: ['grading']),
            new Middleware('permission:view report', only: ['report']),
        ];
    }

    public function index(Request $request): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        $search = $request->search;
        $attendances = $this->attendanceService->index($search);
        return view('attendance.index', compact('attendances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): \Illuminate\Contracts\View\View
    {
        $user_id = $request->user_id;
        return view('attendance.create', compact('user_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $response = $this->attendanceService->markAttendance($request);
        if ($response) {
            return redirect()->route('attendance.index')->with('success', 'Attendance created successfully!');
        }
        return redirect()->route('attendance.index')->with('error', 'Failed to create attendance!');


    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Attendance $attendance): \Illuminate\Contracts\View\View
    {
        $response = $this->attendanceService->getAttendance($request, $attendance);

        $attendances = $response['attendances'];
        $stats = $response['stats'];
        $totalDays = $response['totalDays'];
        $attendanceRate = $response['attendanceRate'];
        $selectedMonth = $response['month'];

        return view('attendance.show', compact('attendances','attendance','stats','totalDays','attendanceRate','selectedMonth'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance  $attendance): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        return view('attendance.edit', compact('attendance'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Attendance  $attendance): \Illuminate\Http\RedirectResponse
    {
        $response = $this->attendanceService->updateAttendance($request, $attendance);
        if ($response) {
            return redirect()->route('attendance.index')->with('success', 'Attendance updated successfully!');
        }
        return redirect()->route('attendance.index')->with('error', 'Failed to update attendance!');

    }

    public function report(Request $request): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        $response = $this->attendanceService->getReport($request);
        $fromDate = $response['fromDate'];
        $toDate = $response['toDate'];
        $status = $response['status'];
        $totalStudents = $response['totalStudents'];
        $totalWorkingDays = $response['totalWorkingDays'];
        $totalPresent = $response['totalPresent'];
        $totalAbsent = $response['totalAbsent'];
        $totalLeave = $response['totalLeave'];
        $overallRate = $response['overallRate'];
        $dailyStats = $response['dailyStats'];
        $studentStats = $response['students'];

        return view('attendance.report', compact(
            'fromDate',
            'toDate',
            'status',
            'totalStudents',
            'totalWorkingDays',
            'totalPresent',
            'totalAbsent',
            'totalLeave',
            'overallRate',
            'dailyStats',
            'studentStats'
        ));
    }

    public function grading(Request $request): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        $response = $this->attendanceService->getGrading($request);
        $gradeFilter   = $response['gradeFilter'];
        $totalStudents = $response['totalStudents'];
        $workingDays  = $response['workingDays'];
        $gradeStats   = $response['gradeStats'];
        $studentGrades = $response['studentGrades'];
        $classAverage  = $response['classAverage'];
        $selectedMonth = $response['selectedMonth'];

        return view('attendance.grading', compact('gradeFilter', 'totalStudents', 'workingDays', 'gradeStats', 'studentGrades', 'classAverage', 'selectedMonth'));
    }

    public function studentAttendance(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        $response = $this->attendanceService->getStudentAttendanceForMarking();
        $todayAttendance = $response['todayAttendance'];
        $monthAttendances = $response['monthAttendances'];
        $stats = $response['stats'];

        return view('attendance.student-attendance', compact('todayAttendance', 'monthAttendances', 'stats'));

    }

    public function markStudentAttendance(Request $request): \Illuminate\Http\RedirectResponse
    {
        $response = $this->attendanceService->markStudentTodayAttendance($request);
        if(is_string($response)){
            return redirect()->route('attendance.student-attendance')->with('success', $response);
        }
        return redirect()->route('attendance.student-attendance')->with('error', 'You have already marked your attendance!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendance  $attendance): \Illuminate\Http\RedirectResponse
    {
        $response = $this->attendanceService->deleteAttendance($attendance);
        if ($response) {
            return redirect()->route('attendance.index')->with('success', 'Attendance deleted successfully!');
        }
        return redirect()->route('attendance.index')->with('error', 'Failed to delete attendance!');
    }
}

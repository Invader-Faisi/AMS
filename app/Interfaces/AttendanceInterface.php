<?php

namespace App\Interfaces;

use App\Models\Attendance;
use Illuminate\Http\Request;


interface AttendanceInterface
{
    //
    public function getAttendances(string $search);

    public function markStudentAttendance(Attendance $attendance);

    public function deleteStudentAttendance(Attendance $attendance);

    public function getStudentAttendance(Attendance $attendance, \Carbon\Carbon $start, \Carbon\Carbon $end);

    public function getAttendanceReport(Request $request, mixed $fromDate, mixed $toDate, mixed $status);

    public function getStudentGrading(Request $request, mixed $gradeFilter, \Carbon\Carbon $startOfMonth, \Carbon\Carbon $endOfMonth);

    public function getStudentTodayAttendance(?\Illuminate\Contracts\Auth\Authenticatable $user, \Carbon\Carbon $today);

    public function getStudentMonthlyAttendance(?\Illuminate\Contracts\Auth\Authenticatable $user);

    public function markStudentTodayAttendance(Attendance $attendance);


}

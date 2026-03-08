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

    public function reportStudentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return User::query();
    }

    public function reportAllStudentAttendanceQuery(mixed $studentIds, mixed $fromDate, mixed $toDate)
    {
        return Attendance::whereBetween('date', [$fromDate, $toDate])
            ->whereIn('user_id', $studentIds)->get()->groupBy('date');
    }

    public function reportAllStudentGradingQuery(mixed $studentIds, Carbon $startOfMonth, Carbon $endOfMonth)
    {
        return Attendance::whereBetween('date', [$startOfMonth, $endOfMonth])
            ->whereIn('user_id', $studentIds)->get()->groupBy('user_id');
    }

    public function reportAllStudentLeaveQuery(mixed $studentIds, mixed $fromDate, mixed $toDate)
    {
        return Leave::where('status', 'approved')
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
    }

    public function reportSingleStudentAttendanceQuery(mixed $studentId, mixed $fromDate, mixed $toDate)
    {
        return Attendance::where('user_id', $studentId)->whereBetween('date', [$fromDate, $toDate])->get();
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

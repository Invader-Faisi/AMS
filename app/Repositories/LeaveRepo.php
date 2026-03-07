<?php

namespace App\Repositories;

use App\Interfaces\LeaveInterface;
use App\Models\Leave;

class LeaveRepo implements LeaveInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getStudentLeaves(?string $search = null): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Leave::with('user')->when($search, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like',  "%{$search}%")
                    ->orWhere('email', 'like',  "%{$search}%");
            })->orWhere('reason', 'like',  "%{$search}%")->orWhere('status', 'like',  "%{$search}%");
        })->orderBy('created_at', 'desc')->paginate(10);
    }


    public function updateStudentLeave(Leave $leave): bool
    {
        return $leave->save();
    }

    public function getStudentAllLeaves(Leave $leave, mixed $selectedYear): array
    {
        $leave->load('user');

        $leaves = $leave->user->leaves()->whereYear('from_date', $selectedYear)->get();

        return [
            'currentLeave' => $leave,
            'leaves' => $leaves
        ];
    }

    public function deleteStudentLeave(Leave $leave): ?bool
    {
        return $leave->delete();
    }

    public function getStudentLeavesForView(?\Illuminate\Contracts\Auth\Authenticatable $user)
    {
        return Leave::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
    }

    public function checkOverLapLeaves(?\Illuminate\Contracts\Auth\Authenticatable $user, mixed $from_date, mixed $to_date)
    {
        return Leave::where('user_id', $user->id)
            ->where(function($query) use ($from_date, $to_date) {
                $query->whereBetween('from_date', [$from_date, $to_date])
                    ->orWhereBetween('to_date', [$from_date, $to_date])
                    ->orWhere(function($q) use ($from_date, $to_date) {
                        $q->where('from_date', '<=', $from_date)
                            ->where('to_date', '>=', $to_date);
                    });
            })->where('status', '!=', 'rejected')->exists();
    }

    public function submitLeaveForApproval(\App\Models\Leave $leave): bool
    {
        return $leave->save();
    }
}

<?php

namespace App\Interfaces;

interface LeaveInterface
{
    //
    public function getStudentLeaves(?string $search);

    public function updateStudentLeave(\App\Models\Leave $leave);

    public function getStudentAllLeaves(\App\Models\Leave $leave, mixed $selectedYear);

    public function deleteStudentLeave(\App\Models\Leave $leave);

    public function getStudentLeavesForView(?\Illuminate\Contracts\Auth\Authenticatable $user);

    public function checkOverLapLeaves(?\Illuminate\Contracts\Auth\Authenticatable $user, mixed $from_date, mixed $to_date);

    public function submitLeaveForApproval(\App\Models\Leave $leave);

}

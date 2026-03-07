<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Services\LeaveService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class LeaveController extends Controller implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     */
    public LeaveService $leaveService;
    public function __construct(LeaveService $leave)
    {
        $this->leaveService = $leave;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('permission:view leave', only: ['index', 'show']),
            new Middleware('permission:approve leave', only: ['update']),
            new Middleware('permission:apply leave', only: ['create', 'store']),
        ];
    }


    public function index(Request $request)
    {
        $search = $request->search;
        $leaves = $this->leaveService->getLeaves($search);
        return view('leave.index', compact('leaves'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        $response = $this->leaveService->getStudentLeavesAndStats();

        $leaves = $response['leaves'];
        $stats = $response['stats'];
        return view('leave.create', compact('leaves', 'stats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $response = $this->leaveService->submitLeaveForApproval($request);
        if (is_string($response)) {
            return redirect()->route('leave.create')->with('success', $response);
        }
        return redirect()->route('leave.create')->with('error', 'You have already submitted a leave in these days');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Leave $leave)
    {
        $response = $this->leaveService->getStudentLeaves($request,$leave);
        $currentLeave = $response['currentLeave'];
        $selectedYear = $response['selectedYear'];
        $monthlyStats = $response['monthlyStats'];
        $totalLeaves = $response['totalLeaves'];
        $approvedLeaves = $response['approvedLeaves'];
        $pendingLeaves = $response['pendingLeaves'];
        $rejectedLeaves = $response['rejectedLeaves'];
        $totalLeaveDays = $response['totalLeaveDays'];
        return view('leave.show', compact(
            'currentLeave','selectedYear',
            'monthlyStats', 'totalLeaves', 'approvedLeaves', 'pendingLeaves', 'rejectedLeaves','totalLeaveDays'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Leave $leave)
    {
        return view('leave.edit', compact('leave'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Leave $leave): \Illuminate\Http\RedirectResponse
    {
        $response = $this->leaveService->updateLeave($request, $leave);
        if ($response) {
            return redirect()->route('leave.index')->with('success', 'Leave updated successfully');
        }
        return redirect()->route('leave.index')->with('error', 'Not able to update leave');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Leave $leave)
    {
        $response = $this->leaveService->deleteLeave($leave);
        if ($response) {
            return redirect()->route('leave.index')->with('success', 'Leave deleted successfully');
        }
        return redirect()->route('leave.index')->with('error', 'Not able to delete leave');
    }
}

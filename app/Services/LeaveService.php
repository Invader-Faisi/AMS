<?php

namespace App\Services;

use App\Interfaces\LeaveInterface;
use App\Models\Leave;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Twilio\Rest\Client;

class LeaveService
{
    /**
     * Create a new class instance.
     */

    public LeaveInterface $leaveInterface;
    public function __construct(LeaveInterface $leave)
    {
        $this->leaveInterface = $leave;
    }

    public function getLeaves(?string $search)
    {
        return $this->leaveInterface->getStudentLeaves($search);
    }

    public function updateLeave(Request $request, Leave $leave)
    {
        $data = $request->validate([
            'user_id' => 'required',
            'status' => 'required',
            'comment' => 'nullable',
        ]);

        $leave->status  = $data['status'];
        $leave->comment = $data['comment'];

        return $this->leaveInterface->updateStudentLeave($leave);
    }
    public function getStudentLeaves(Request $request, Leave $leave): array
    {
        $selectedYear = $request->get('year', now()->year);

        $response = $this->leaveInterface->getStudentAllLeaves($leave, $selectedYear);

        $leaves = $response['leaves'];

        $monthlyStats = [];
        $totalLeaveDays = 0;

        for ($month = 1; $month <= 12; $month++) {

            $monthLeaves = $leaves->filter(fn($l) =>
                Carbon::parse($l->from_date)->month === $month
            );

            $days = $monthLeaves->sum(fn($l) =>
                Carbon::parse($l->from_date)
                    ->diffInDays(Carbon::parse($l->to_date)) + 1
            );

            $monthlyStats[$month] = [
                'total' => $monthLeaves->count(),
                'approved' => $monthLeaves->where('status', 'approved')->count(),
                'pending' => $monthLeaves->where('status', 'pending')->count(),
                'rejected' => $monthLeaves->where('status', 'rejected')->count(),
                'days' => $days
            ];

            $totalLeaveDays += $days;
        }

        return [
            'currentLeave' => $response['currentLeave'],
            'selectedYear' => $selectedYear,
            'monthlyStats' => $monthlyStats,
            'totalLeaves' => $leaves->count(),
            'approvedLeaves' => $leaves->where('status', 'approved')->count(),
            'pendingLeaves' => $leaves->where('status', 'pending')->count(),
            'rejectedLeaves' => $leaves->where('status', 'rejected')->count(),
            'totalLeaveDays' => $totalLeaveDays
        ];
    }

    public function deleteLeave(Leave $leave)
    {
        return $this->leaveInterface->deleteStudentLeave($leave);
    }

    public function getStudentLeavesAndStats()
    {
        $user = auth()->user();
        $leaves = $this->leaveInterface->getStudentLeavesForView($user);
        $stats = [
            'pending' => $leaves->where('status', 'pending')->count(),
            'approved' => $leaves->where('status', 'approved')->count(),
            'rejected' => $leaves->where('status', 'rejected')->count(),
            'total' => $leaves->count()
        ];

        return [
            'leaves' => $leaves,
            'stats' => $stats
        ];

    }

    public function submitLeaveForApproval(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'from_date' => 'required|date|after_or_equal:today',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string|min:10|max:500',
        ], [
            'from_date.after_or_equal' => 'Leave cannot start from past date.',
            'to_date.after_or_equal' => 'End date must be after start date.',
            'reason.min' => 'Please provide at least 10 characters for reason.'
        ]);

        $checkOverLap = $this->leaveInterface->checkOverLapLeaves($user,$data['from_date'], $data['to_date']);

        if ($checkOverLap) {
            return false;
        }

        $leave = new Leave([
            'user_id' => $user->id,
            'from_date' => $data['from_date'],
            'to_date' => $data['to_date'],
            'reason' => $data['reason'],
            'status' => 'pending',
            'comment' => null
        ]);

        $response =  $this->leaveInterface->submitLeaveForApproval($leave);
        if ($response) {
            $phone = '+923208822590';
            $msg = $user->name . ' has submitted leave application';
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

            return "Leave submitted and notification sent to: " . $phone;

        } catch (\Exception $e) {
            return "Task created but error sending message: " . $e->getMessage();
        }
    }
}

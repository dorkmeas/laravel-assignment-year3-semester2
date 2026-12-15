<?php

namespace App\Http\Controllers\Student;

use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $tickets = $user->ticketsAsStudent()->with('category')->latest()->limit(10)->get();

        $counts = [
            'total' => $user->ticketsAsStudent()->count(),
            'submitted' => $user->ticketsAsStudent()->status(TicketStatus::Submitted)->count(),
            'in_progress' => $user->ticketsAsStudent()->whereIn('status', [
                TicketStatus::UnderReview->value,
                TicketStatus::Assigned->value,
                TicketStatus::InProgress->value,
            ])->count(),
            'resolved' => $user->ticketsAsStudent()->whereIn('status', [
                TicketStatus::Resolved->value,
                TicketStatus::Closed->value,
            ])->count(),
        ];

        return view('student.dashboard', compact('tickets', 'counts'));
    }
}

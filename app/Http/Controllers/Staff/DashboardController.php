<?php

namespace App\Http\Controllers\Staff;

use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $tickets = $user->assignedTickets()->with('category', 'student')->latest('assigned_at')->limit(10)->get();

        $counts = [
            'assigned' => $user->assignedTickets()->count(),
            'in_progress' => $user->assignedTickets()->status(TicketStatus::InProgress)->count(),
            'resolved' => $user->assignedTickets()->whereIn('status', [
                TicketStatus::Resolved->value,
                TicketStatus::Closed->value,
            ])->count(),
            'new' => $user->assignedTickets()->status(TicketStatus::Assigned)->count(),
        ];

        return view('staff.dashboard', compact('tickets', 'counts'));
    }
}

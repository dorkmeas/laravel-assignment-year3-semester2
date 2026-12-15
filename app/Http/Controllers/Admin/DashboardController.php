<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\ReportService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private ReportService $reports)
    {
    }

    public function __invoke(): View
    {
        $summary = $this->reports->summary();

        $recent = Ticket::with(['category', 'student', 'assignee'])
            ->latest()
            ->limit(10)
            ->get();

        $awaiting = Ticket::whereIn('status', [
            TicketStatus::Submitted->value,
            TicketStatus::UnderReview->value,
        ])->count();

        return view('admin.dashboard', compact('summary', 'recent', 'awaiting'));
    }
}

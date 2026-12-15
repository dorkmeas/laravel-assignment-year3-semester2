<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Ticket;
use App\Models\User;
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
        $trends = $this->reports->monthlyTrends(6);
        $staffPerf = $this->reports->staffPerformance();

        $users = [
            'total' => User::count(),
            'students' => User::role(UserRole::Student)->count(),
            'staff' => User::role(UserRole::Staff)->count(),
            'admins' => User::role(UserRole::Admin)->count(),
            'super_admins' => User::role(UserRole::SuperAdmin)->count(),
        ];

        $recentActivity = ActivityLog::with('user')->latest('created_at')->limit(15)->get();

        return view('superadmin.dashboard', compact('summary', 'trends', 'staffPerf', 'users', 'recentActivity'));
    }
}

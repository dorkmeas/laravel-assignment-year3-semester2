<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use App\Enums\UserRole;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private ReportService $reports)
    {
    }

    public function index(Request $request): View
    {
        $from = $request->filled('from') ? Carbon::parse($request->from) : now()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->to) : now();

        $summary = $this->reports->summary(
            $from,
            $to,
            $request->category_id ? (int) $request->category_id : null,
            $request->staff_id ? (int) $request->staff_id : null
        );

        $staffPerf = $this->reports->staffPerformance($from, $to);
        $trends = $this->reports->monthlyTrends(6);
        $categories = Category::active()->get();
        $staff = User::role(UserRole::Staff)->active()->orderBy('name')->get();

        return view('superadmin.reports.index', compact(
            'summary',
            'staffPerf',
            'trends',
            'categories',
            'staff',
            'from',
            'to'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $from = $request->filled('from') ? Carbon::parse($request->from) : now()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->to) : now();

        $summary = $this->reports->summary($from, $to);

        $filename = 'campusdesk-report-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($summary, $from, $to) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Excel
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [__('reports.title'), now()->toDateTimeString()]);
            fputcsv($out, [__('reports.period'), $from->toDateString(), $to->toDateString()]);
            fputcsv($out, []);
            fputcsv($out, [__('reports.metric'), __('reports.value')]);
            fputcsv($out, [__('reports.total_tickets'), $summary['total']]);
            fputcsv($out, [__('reports.resolved'), $summary['resolved']]);
            fputcsv($out, [__('reports.pending'), $summary['pending']]);
            fputcsv($out, [__('reports.avg_resolution_hours'), $summary['avg_resolution_hours'] ?? 'N/A']);
            fputcsv($out, []);
            fputcsv($out, [__('reports.by_status')]);
            foreach ($summary['by_status'] as $status => $count) {
                fputcsv($out, [$status, $count]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Print-friendly HTML report (browser "Save as PDF" / Print).
     * Avoids external PDF libraries while supporting Khmer text.
     */
    public function exportPdf(\Illuminate\Http\Request $request): \Illuminate\View\View
    {
        $from = $request->filled('from') ? \Carbon\Carbon::parse($request->from) : now()->startOfMonth();
        $to = $request->filled('to') ? \Carbon\Carbon::parse($request->to) : now();

        $summary = $this->reports->summary(
            $from,
            $to,
            $request->category_id ? (int) $request->category_id : null,
            $request->staff_id ? (int) $request->staff_id : null
        );
        $staffPerf = $this->reports->staffPerformance($from, $to);
        $trends = $this->reports->monthlyTrends(6);

        return view('superadmin.reports.print', compact('summary', 'staffPerf', 'trends', 'from', 'to'));
    }
}

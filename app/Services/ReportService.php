<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function summary(?Carbon $from = null, ?Carbon $to = null, ?int $categoryId = null, ?int $staffId = null): array
    {
        $query = Ticket::query();

        if ($from) {
            $query->where('submitted_at', '>=', $from->startOfDay());
        }
        if ($to) {
            $query->where('submitted_at', '<=', $to->endOfDay());
        }
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        if ($staffId) {
            $query->where('assigned_to', $staffId);
        }

        $base = clone $query;

        $byStatus = (clone $base)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $byCategory = (clone $base)
            ->join('categories', 'tickets.category_id', '=', 'categories.id')
            ->select('categories.id', 'categories.name_en', 'categories.name_km', DB::raw('count(*) as total'))
            ->groupBy('categories.id', 'categories.name_en', 'categories.name_km')
            ->orderByDesc('total')
            ->get();

        $avgResolutionHours = (clone $base)
            ->whereNotNull('resolved_at')
            ->whereNotNull('submitted_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, submitted_at, resolved_at)) as avg_hours')
            ->value('avg_hours');

        return [
            'total' => (clone $base)->count(),
            'by_status' => $byStatus,
            'by_category' => $byCategory,
            'resolved' => (clone $base)->where('status', TicketStatus::Resolved->value)->count()
                + (clone $base)->where('status', TicketStatus::Closed->value)->count(),
            'pending' => (clone $base)->whereNotIn('status', [
                TicketStatus::Resolved->value,
                TicketStatus::Closed->value,
            ])->count(),
            'avg_resolution_hours' => $avgResolutionHours !== null ? round((float) $avgResolutionHours, 1) : null,
        ];
    }

    public function staffPerformance(?Carbon $from = null, ?Carbon $to = null): Collection
    {
        $query = User::query()->role(UserRole::Staff)->active();

        return $query->withCount([
            'assignedTickets as assigned_count' => function ($q) use ($from, $to) {
                if ($from) {
                    $q->where('assigned_at', '>=', $from);
                }
                if ($to) {
                    $q->where('assigned_at', '<=', $to);
                }
            },
            'assignedTickets as resolved_count' => function ($q) use ($from, $to) {
                $q->whereIn('status', [TicketStatus::Resolved->value, TicketStatus::Closed->value]);
                if ($from) {
                    $q->where('resolved_at', '>=', $from);
                }
                if ($to) {
                    $q->where('resolved_at', '<=', $to);
                }
            },
            'assignedTickets as pending_count' => function ($q) {
                $q->whereNotIn('status', [TicketStatus::Resolved->value, TicketStatus::Closed->value]);
            },
        ])->get();
    }

    public function monthlyTrends(int $months = 6): array
    {
        $start = now()->subMonths($months - 1)->startOfMonth();

        $rows = Ticket::query()
            ->where('submitted_at', '>=', $start)
            ->selectRaw("DATE_FORMAT(submitted_at, '%Y-%m') as month, count(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $labels = [];
        $data = [];
        for ($i = 0; $i < $months; $i++) {
            $key = $start->copy()->addMonths($i)->format('Y-m');
            $labels[] = $key;
            $data[] = $rows[$key] ?? 0;
        }

        return compact('labels', 'data');
    }
}

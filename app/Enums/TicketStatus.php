<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case Assigned = 'assigned';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Submitted => __('tickets.status.submitted'),
            self::UnderReview => __('tickets.status.under_review'),
            self::Assigned => __('tickets.status.assigned'),
            self::InProgress => __('tickets.status.in_progress'),
            self::Resolved => __('tickets.status.resolved'),
            self::Closed => __('tickets.status.closed'),
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Submitted => 'bg-slate-100 text-slate-800',
            self::UnderReview => 'bg-amber-100 text-amber-800',
            self::Assigned => 'bg-blue-100 text-blue-800',
            self::InProgress => 'bg-indigo-100 text-indigo-800',
            self::Resolved => 'bg-emerald-100 text-emerald-800',
            self::Closed => 'bg-gray-200 text-gray-700',
        };
    }

    /**
     * Allowed next statuses from the current status.
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Submitted => [self::UnderReview],
            self::UnderReview => [self::Assigned, self::Submitted],
            self::Assigned => [self::InProgress, self::UnderReview],
            self::InProgress => [self::Resolved, self::Assigned],
            self::Resolved => [self::Closed, self::InProgress],
            self::Closed => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

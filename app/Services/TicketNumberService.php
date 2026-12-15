<?php

namespace App\Services;

use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

class TicketNumberService
{
    /**
     * Generate unique human-readable ticket number: CD-YYYY-NNNNN
     */
    public function generate(): string
    {
        $year = now()->format('Y');
        $prefix = "CD-{$year}-";

        return DB::transaction(function () use ($prefix, $year) {
            $last = Ticket::query()
                ->where('ticket_number', 'like', $prefix.'%')
                ->lockForUpdate()
                ->orderByDesc('ticket_number')
                ->value('ticket_number');

            $seq = 1;
            if ($last && preg_match('/CD-\d{4}-(\d+)/', $last, $m)) {
                $seq = (int) $m[1] + 1;
            }

            return sprintf('CD-%s-%05d', $year, $seq);
        });
    }
}

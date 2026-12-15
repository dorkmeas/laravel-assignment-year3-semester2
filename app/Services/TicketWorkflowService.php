<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\TicketStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TicketWorkflowService
{
    /**
     * Transition a ticket to a new status with authorization and history.
     */
    public function transition(Ticket $ticket, TicketStatus $newStatus, User $actor, ?string $note = null): Ticket
    {
        $current = $ticket->status instanceof TicketStatus
            ? $ticket->status
            : TicketStatus::from($ticket->status);

        if (! $current->canTransitionTo($newStatus)) {
            throw new InvalidArgumentException(
                __('tickets.errors.invalid_transition', [
                    'from' => $current->label(),
                    'to' => $newStatus->label(),
                ])
            );
        }

        $this->assertActorMayTransition($ticket, $current, $newStatus, $actor);

        return DB::transaction(function () use ($ticket, $current, $newStatus, $actor, $note) {
            $ticket->status = $newStatus;

            if ($newStatus === TicketStatus::Resolved) {
                $ticket->resolved_at = now();
            }
            if ($newStatus === TicketStatus::Closed) {
                $ticket->closed_at = now();
            }

            $ticket->save();

            TicketStatusHistory::create([
                'ticket_id' => $ticket->id,
                'changed_by' => $actor->id,
                'previous_status' => $current->value,
                'new_status' => $newStatus->value,
                'note' => $note,
                'created_at' => now(),
            ]);

            return $ticket->fresh(['statusHistories', 'assignee', 'student', 'category']);
        });
    }

    public function assign(Ticket $ticket, User $staff, User $assigner, ?string $note = null): Ticket
    {
        if (! $staff->isStaff() || ! $staff->is_active) {
            throw new InvalidArgumentException(__('tickets.errors.invalid_assignee'));
        }

        if (! $assigner->canAssignTickets()) {
            throw new InvalidArgumentException(__('tickets.errors.unauthorized_assign'));
        }

        return DB::transaction(function () use ($ticket, $staff, $assigner, $note) {
            $previous = $ticket->status instanceof TicketStatus
                ? $ticket->status
                : TicketStatus::from($ticket->status);

            $ticket->assigned_to = $staff->id;
            $ticket->assigned_by = $assigner->id;
            $ticket->assigned_at = now();
            $ticket->status = TicketStatus::Assigned;
            $ticket->save();

            TicketStatusHistory::create([
                'ticket_id' => $ticket->id,
                'changed_by' => $assigner->id,
                'previous_status' => $previous->value,
                'new_status' => TicketStatus::Assigned->value,
                'note' => $note ?? __('tickets.notes.assigned_to', ['name' => $staff->name]),
                'created_at' => now(),
            ]);

            return $ticket->fresh(['assignee', 'statusHistories']);
        });
    }

    protected function assertActorMayTransition(
        Ticket $ticket,
        TicketStatus $from,
        TicketStatus $to,
        User $actor
    ): void {
        if ($actor->isSuperAdmin() || $actor->isAdmin()) {
            return;
        }

        if ($actor->isStaff()) {
            if ((int) $ticket->assigned_to !== (int) $actor->id) {
                throw new InvalidArgumentException(__('tickets.errors.not_assigned'));
            }

            $staffAllowed = [
                [TicketStatus::Assigned, TicketStatus::InProgress],
                [TicketStatus::InProgress, TicketStatus::Resolved],
            ];

            foreach ($staffAllowed as [$a, $b]) {
                if ($from === $a && $to === $b) {
                    return;
                }
            }

            throw new InvalidArgumentException(__('tickets.errors.unauthorized_transition'));
        }

        throw new InvalidArgumentException(__('tickets.errors.unauthorized_transition'));
    }
}

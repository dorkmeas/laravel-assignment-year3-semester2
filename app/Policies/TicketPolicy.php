<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Ticket $ticket): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return true;
        }

        if ($user->isStudent()) {
            return (int) $ticket->student_id === (int) $user->id;
        }

        if ($user->isStaff()) {
            return (int) $ticket->assigned_to === (int) $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isStudent() && $user->is_active;
    }

    public function assign(User $user, Ticket $ticket): bool
    {
        return $user->canAssignTickets() && $user->is_active;
    }

    public function updateStatus(User $user, Ticket $ticket): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return true;
        }

        if ($user->isStaff()) {
            return (int) $ticket->assigned_to === (int) $user->id;
        }

        return false;
    }

    public function uploadResolution(User $user, Ticket $ticket): bool
    {
        return $user->isStaff()
            && $user->is_active
            && (int) $ticket->assigned_to === (int) $user->id;
    }
}

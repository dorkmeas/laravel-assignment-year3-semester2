<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\TicketWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(
        private TicketWorkflowService $workflow,
        private ActivityLogService $activity
    ) {
    }

    public function index(Request $request): View
    {
        $tickets = Ticket::with(['category', 'student', 'assignee'])
            ->when($request->q, fn ($q) => $q->where(function ($qq) use ($request) {
                $qq->where('title', 'like', '%'.$request->q.'%')
                    ->orWhere('ticket_number', 'like', '%'.$request->q.'%')
                    ->orWhere('location', 'like', '%'.$request->q.'%');
            }))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->category_id, fn ($q) => $q->where('category_id', $request->category_id))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $staff = User::role(UserRole::Staff)->active()->orderBy('name')->get();

        return view('admin.tickets.index', compact('tickets', 'staff'));
    }

    public function show(Ticket $ticket): View
    {
        $this->authorize('view', $ticket);

        $ticket->load([
            'category',
            'student',
            'assignee',
            'assigner',
            'issueAttachments',
            'resolutionAttachments',
            'statusHistories.changer',
        ]);

        $staff = User::role(UserRole::Staff)->active()->orderBy('name')->get();

        return view('admin.tickets.show', compact('ticket', 'staff'));
    }

    public function review(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('assign', $ticket);

        $this->workflow->transition(
            $ticket,
            TicketStatus::UnderReview,
            $request->user(),
            $request->input('note')
        );

        return back()->with('success', __('tickets.messages.status_updated'));
    }

    public function assign(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('assign', $ticket);

        $data = $request->validate([
            'staff_id' => ['required', 'exists:users,id'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $staff = User::findOrFail($data['staff_id']);

        $this->workflow->assign($ticket, $staff, $request->user(), $data['note'] ?? null);
        $this->activity->log('ticket.assigned', $request->user(), $ticket, $staff->name);

        return back()->with('success', __('tickets.messages.assigned'));
    }

    public function close(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('updateStatus', $ticket);

        $this->workflow->transition(
            $ticket,
            TicketStatus::Closed,
            $request->user(),
            $request->input('note')
        );

        $this->activity->log('ticket.closed', $request->user(), $ticket);

        return back()->with('success', __('tickets.messages.closed'));
    }
}

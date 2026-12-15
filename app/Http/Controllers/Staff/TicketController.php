<?php

namespace App\Http\Controllers\Staff;

use App\Enums\AttachmentType;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\ActivityLogService;
use App\Services\AttachmentService;
use App\Services\TicketWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(
        private TicketWorkflowService $workflow,
        private AttachmentService $attachments,
        private ActivityLogService $activity
    ) {
    }

    public function index(Request $request): View
    {
        $tickets = $request->user()
            ->assignedTickets()
            ->with(['category', 'student'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest('assigned_at')
            ->paginate(15)
            ->withQueryString();

        return view('staff.tickets.index', compact('tickets'));
    }

    public function show(Request $request, Ticket $ticket): View
    {
        $this->authorize('view', $ticket);

        $ticket->load([
            'category',
            'student',
            'issueAttachments',
            'resolutionAttachments',
            'statusHistories.changer',
        ]);

        return view('staff.tickets.show', compact('ticket'));
    }

    public function start(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('updateStatus', $ticket);

        $this->workflow->transition($ticket, TicketStatus::InProgress, $request->user(), $request->input('note'));

        $this->activity->log('ticket.in_progress', $request->user(), $ticket);

        return back()->with('success', __('tickets.messages.status_updated'));
    }

    public function resolve(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('updateStatus', $ticket);
        $this->authorize('uploadResolution', $ticket);

        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:2000'],
            'evidence' => ['nullable', 'array', 'max:5'],
            'evidence.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('evidence')) {
            foreach ($request->file('evidence') as $file) {
                $this->attachments->store($ticket, $file, $request->user(), AttachmentType::Resolution);
            }
        }

        $this->workflow->transition(
            $ticket,
            TicketStatus::Resolved,
            $request->user(),
            $data['note'] ?? __('tickets.notes.resolved')
        );

        $this->activity->log('ticket.resolved', $request->user(), $ticket);

        return back()->with('success', __('tickets.messages.resolved'));
    }
}

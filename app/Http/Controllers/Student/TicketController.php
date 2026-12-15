<?php

namespace App\Http\Controllers\Student;

use App\Enums\AttachmentType;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketStatusHistory;
use App\Services\ActivityLogService;
use App\Services\AttachmentService;
use App\Services\TicketNumberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(
        private TicketNumberService $numbers,
        private AttachmentService $attachments,
        private ActivityLogService $activity
    ) {
    }

    public function index(Request $request): View
    {
        $tickets = $request->user()
            ->ticketsAsStudent()
            ->with(['category', 'assignee'])
            ->when($request->q, fn ($q) => $q->where(function ($qq) use ($request) {
                $qq->where('title', 'like', '%'.$request->q.'%')
                    ->orWhere('ticket_number', 'like', '%'.$request->q.'%');
            }))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('student.tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        $categories = Category::active()->get();

        return view('student.tickets.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Ticket::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:5000'],
            'category_id' => ['required', 'exists:categories,id'],
            'location' => ['required', 'string', 'max:255'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $ticket = DB::transaction(function () use ($request, $data) {
            $ticket = Ticket::create([
                'ticket_number' => $this->numbers->generate(),
                'student_id' => $request->user()->id,
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'location' => $data['location'],
                'status' => TicketStatus::Submitted,
                'submitted_at' => now(),
            ]);

            TicketStatusHistory::create([
                'ticket_id' => $ticket->id,
                'changed_by' => $request->user()->id,
                'previous_status' => null,
                'new_status' => TicketStatus::Submitted->value,
                'note' => __('tickets.notes.submitted'),
                'created_at' => now(),
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    $this->attachments->store($ticket, $file, $request->user(), AttachmentType::Issue);
                }
            }

            return $ticket;
        });

        $this->activity->log('ticket.submitted', $request->user(), $ticket, $ticket->ticket_number);

        return redirect()
            ->route('student.tickets.show', $ticket)
            ->with('success', __('tickets.messages.submitted', ['number' => $ticket->ticket_number]));
    }

    public function show(Request $request, Ticket $ticket): View
    {
        $this->authorize('view', $ticket);

        $ticket->load([
            'category',
            'assignee',
            'issueAttachments',
            'resolutionAttachments',
            'statusHistories.changer',
        ]);

        return view('student.tickets.show', compact('ticket'));
    }
}

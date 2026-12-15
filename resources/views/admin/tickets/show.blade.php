@extends('layouts.app')

@section('title', $ticket->ticket_number)

@section('content')
<div class="card card-body mb-6">
    <p class="text-sm text-muted">{{ $ticket->ticket_number }}</p>
    <h1 class="page-title mt-1">{{ $ticket->title }}</h1>
    <span class="badge {{ $ticket->status->badgeClass() }} mt-3">{{ $ticket->status->label() }}</span>
    <p class="mt-4 whitespace-pre-wrap text-sm">{{ $ticket->description }}</p>
    <p class="text-sm mt-3 text-muted">{{ $ticket->location }} · {{ $ticket->student?->name }}</p>
</div>

@if ($ticket->issueAttachments->isNotEmpty())
<div class="card card-body mb-6">
    <h2 class="section-title mb-3">{{ __('tickets.issue_photos') }}</h2>
    <div class="flex flex-wrap gap-3">
        @foreach ($ticket->issueAttachments as $att)
            <a href="{{ route('attachments.show', $att) }}" data-lightbox="{{ route('attachments.show', $att) }}" class="block w-28 h-28 rounded-xl overflow-hidden border border-edge bg-chip">
                <img src="{{ route('attachments.show', $att) }}" alt="" class="w-full h-full object-cover">
            </a>
        @endforeach
    </div>
</div>
@endif

@if ($ticket->resolutionAttachments->isNotEmpty())
<div class="card card-body mb-6">
    <h2 class="section-title mb-3">{{ __('tickets.evidence') }}</h2>
    <div class="flex flex-wrap gap-3">
        @foreach ($ticket->resolutionAttachments as $att)
            <a href="{{ route('attachments.show', $att) }}" data-lightbox="{{ route('attachments.show', $att) }}" class="block w-28 h-28 rounded-xl overflow-hidden border border-edge bg-chip">
                <img src="{{ route('attachments.show', $att) }}" alt="" class="w-full h-full object-cover">
            </a>
        @endforeach
    </div>
</div>
@endif

@if ($ticket->status === \App\Enums\TicketStatus::Submitted)
    <form method="POST" action="{{ route('admin.tickets.review', $ticket) }}" class="mb-4">
        @csrf
        <button type="submit" class="btn-accent">Mark Under Review</button>
    </form>
@endif

@if (in_array($ticket->status, [\App\Enums\TicketStatus::Submitted, \App\Enums\TicketStatus::UnderReview, \App\Enums\TicketStatus::Assigned], true))
    <form method="POST" action="{{ route('admin.tickets.assign', $ticket) }}" class="card card-body mb-4 space-y-4">
        @csrf
        <div>
            <label class="form-label" for="staff_id">Assign staff</label>
            <select id="staff_id" name="staff_id" required class="form-select">
                @foreach ($staff as $s)
                    <option value="{{ $s->id }}" @selected($ticket->assigned_to == $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" for="note">Note</label>
            <textarea id="note" name="note" rows="2" class="form-input" placeholder="Optional note"></textarea>
        </div>
        <button type="submit" class="btn-accent">Assign</button>
    </form>
@endif

@if ($ticket->status === \App\Enums\TicketStatus::Resolved)
    <form method="POST" action="{{ route('admin.tickets.close', $ticket) }}" class="mb-4">
        @csrf
        <button type="submit" class="btn-primary">Close ticket</button>
    </form>
@endif

<div class="card card-body mt-6">
    <h2 class="section-title mb-4">{{ __('tickets.history') }}</h2>
    <div class="space-y-3 text-sm">
        @foreach ($ticket->statusHistories as $h)
            <p>
                <span class="font-medium">{{ $h->previous_status?->label() ?? '—' }} → {{ $h->new_status->label() }}</span>
                <span class="text-muted"> · {{ $h->changer?->name }} · {{ $h->created_at?->format('Y-m-d H:i') }}</span>
            </p>
        @endforeach
    </div>
</div>
@endsection

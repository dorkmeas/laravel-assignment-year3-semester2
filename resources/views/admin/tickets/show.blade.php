@extends('layouts.app')

@section('title', $ticket->ticket_number)

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="nav-link">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
        {{ __('navigation.dashboard') }}
    </a>
    <a href="{{ route('admin.tickets.index') }}" class="nav-link-active">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
        {{ __('navigation.tickets') }}
    </a>
@endsection

@section('content')
<div class="card card-body mb-6">
    <p class="text-sm text-[#6e6e73]">{{ $ticket->ticket_number }}</p>
    <h1 class="page-title mt-1">{{ $ticket->title }}</h1>
    <span class="badge {{ $ticket->status->badgeClass() }} mt-3">{{ $ticket->status->label() }}</span>
    <p class="mt-4 whitespace-pre-wrap text-sm text-[#1d1d1f]">{{ $ticket->description }}</p>
    <p class="text-sm mt-3 text-[#6e6e73]">{{ $ticket->location }} · {{ $ticket->student?->name }}</p>
</div>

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
                <span class="text-[#6e6e73]"> · {{ $h->changer?->name }} · {{ $h->created_at?->format('Y-m-d H:i') }}</span>
            </p>
        @endforeach
    </div>
</div>
@endsection

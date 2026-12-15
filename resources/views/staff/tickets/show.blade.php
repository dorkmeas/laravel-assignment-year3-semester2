@extends('layouts.app')

@section('title', $ticket->ticket_number)

@section('sidebar')
    <a href="{{ route('staff.dashboard') }}" class="nav-link">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
        {{ __('navigation.dashboard') }}
    </a>
    <a href="{{ route('staff.tickets.index') }}" class="nav-link-active">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
        {{ __('navigation.assigned') }}
    </a>
@endsection

@section('content')
<div class="card card-body mb-6">
    <p class="text-sm text-[#6e6e73]">{{ $ticket->ticket_number }}</p>
    <h1 class="page-title mt-1">{{ $ticket->title }}</h1>
    <span class="badge {{ $ticket->status->badgeClass() }} mt-3">{{ $ticket->status->label() }}</span>
    <p class="mt-4 whitespace-pre-wrap text-sm">{{ $ticket->description }}</p>
    <p class="mt-3 text-sm text-[#6e6e73]">{{ __('tickets.location') }}: {{ $ticket->location }}</p>
</div>

@if ($ticket->issueAttachments->count())
    <div class="card card-body mb-6">
        <h2 class="section-title mb-3">{{ __('tickets.issue_photos') }}</h2>
        <div class="flex flex-wrap gap-3">
            @foreach ($ticket->issueAttachments as $a)
                <a href="{{ route('attachments.show', $a) }}" target="_blank" class="block w-24 h-24 rounded-xl overflow-hidden border border-[#e8e8ed]">
                    <img src="{{ route('attachments.show', $a) }}" alt="" class="w-full h-full object-cover">
                </a>
            @endforeach
        </div>
    </div>
@endif

@if ($ticket->status === \App\Enums\TicketStatus::Assigned)
    <form method="POST" action="{{ route('staff.tickets.start', $ticket) }}" class="mb-4">
        @csrf
        <button type="submit" class="btn-accent">Start work (In Progress)</button>
    </form>
@endif

@if (in_array($ticket->status, [\App\Enums\TicketStatus::Assigned, \App\Enums\TicketStatus::InProgress], true))
    <form method="POST" action="{{ route('staff.tickets.resolve', $ticket) }}" enctype="multipart/form-data" class="card card-body space-y-4 mb-6">
        @csrf
        <div>
            <label class="form-label" for="note">Note</label>
            <textarea id="note" name="note" rows="3" class="form-input"></textarea>
        </div>
        <div>
            <label class="form-label" for="evidence">{{ __('tickets.evidence') }}</label>
            <input id="evidence" type="file" name="evidence[]" accept="image/*" multiple
                   class="block w-full text-sm text-[#6e6e73] file:mr-4 file:rounded-xl file:border-0 file:bg-[#f5f5f7] file:px-4 file:py-2 file:text-sm file:font-medium file:text-[#1d1d1f]">
        </div>
        <button type="submit" class="btn-primary bg-emerald-600 hover:bg-emerald-700 focus-visible:ring-emerald-600">Mark Resolved</button>
    </form>
@endif

<div class="card card-body">
    <h2 class="section-title mb-4">{{ __('tickets.history') }}</h2>
    <div class="space-y-3 text-sm">
        @foreach ($ticket->statusHistories as $h)
            <div>
                <p class="font-medium">{{ $h->previous_status?->label() ?? '—' }} → {{ $h->new_status->label() }}
                    <span class="font-normal text-[#6e6e73]"> · {{ $h->changer?->name }} · {{ $h->created_at?->format('Y-m-d H:i') }}</span>
                </p>
                @if ($h->note)
                    <p class="text-[#6e6e73] mt-0.5">{{ $h->note }}</p>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection

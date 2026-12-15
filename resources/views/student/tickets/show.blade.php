@extends('layouts.app')

@section('title', $ticket->ticket_number)

@section('sidebar')
    <a href="{{ route('student.dashboard') }}" class="nav-link">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
        {{ __('navigation.dashboard') }}
    </a>
    <a href="{{ route('student.tickets.index') }}" class="nav-link-active">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
        {{ __('navigation.my_tickets') }}
    </a>
    <a href="{{ route('student.tickets.create') }}" class="nav-link">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        {{ __('navigation.new_ticket') }}
    </a>
@endsection

@section('content')
<div class="mb-6 flex flex-wrap items-start justify-between gap-3">
    <div>
        <p class="text-sm text-muted mb-1">{{ $ticket->ticket_number }}</p>
        <h1 class="page-title">{{ $ticket->title }}</h1>
    </div>
    <span class="badge {{ $ticket->status->badgeClass() }} text-sm px-3 py-1">{{ $ticket->status->label() }}</span>
</div>

<div class="card card-body mb-6">
    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
        <div>
            <dt class="text-muted">{{ __('tickets.category') }}</dt>
            <dd class="font-medium mt-0.5">{{ $ticket->category?->localizedName() }}</dd>
        </div>
        <div>
            <dt class="text-muted">{{ __('tickets.location') }}</dt>
            <dd class="font-medium mt-0.5">{{ $ticket->location }}</dd>
        </div>
        <div>
            <dt class="text-muted">Submitted</dt>
            <dd class="font-medium mt-0.5">{{ optional($ticket->submitted_at)->format('Y-m-d H:i') }}</dd>
        </div>
        <div>
            <dt class="text-muted">Staff</dt>
            <dd class="font-medium mt-0.5">{{ $ticket->assignee?->name ?? '—' }}</dd>
        </div>
    </dl>
    <div class="mt-5 pt-5 border-t border-edge text-sm">
        <p class="text-muted mb-1.5">{{ __('tickets.description') }}</p>
        <p class="whitespace-pre-wrap text-ink">{{ $ticket->description }}</p>
    </div>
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

<div class="card card-body">
    <h2 class="section-title mb-4">{{ __('tickets.history') }}</h2>
    <ol class="space-y-4 text-sm">
        @foreach ($ticket->statusHistories as $h)
            <li class="flex gap-3 border-l-2 border-edge pl-4">
                <div>
                    <p class="font-medium text-ink">
                        {{ $h->previous_status?->label() ?? '—' }} → {{ $h->new_status->label() }}
                    </p>
                    <p class="text-muted mt-0.5">{{ $h->changer?->name }} · {{ $h->created_at?->format('Y-m-d H:i') }}</p>
                    @if ($h->note)
                        <p class="mt-1 text-ink">{{ $h->note }}</p>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</div>
@endsection

@extends('layouts.app')

@section('title', $ticket->ticket_number)

@section('sidebar')
    <a href="{{ route('student.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.dashboard') }}</a>
    <a href="{{ route('student.tickets.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.my_tickets') }}</a>
@endsection

@section('content')
<div class="mb-4">
    <a href="{{ route('student.tickets.index') }}" class="text-sm text-slate-500 hover:text-slate-800">&larr; Back</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-sm text-slate-500">{{ $ticket->ticket_number }}</p>
            <h1 class="text-2xl font-semibold mt-1">{{ $ticket->title }}</h1>
        </div>
        <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium {{ $ticket->status->badgeClass() }}">
            {{ $ticket->status->label() }}
        </span>
    </div>
    <dl class="mt-6 grid sm:grid-cols-2 gap-4 text-sm">
        <div>
            <dt class="text-slate-500">{{ __('tickets.category') }}</dt>
            <dd class="font-medium">{{ $ticket->category?->localizedName() }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">{{ __('tickets.location') }}</dt>
            <dd class="font-medium">{{ $ticket->location }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Submitted</dt>
            <dd class="font-medium">{{ optional($ticket->submitted_at)->format('Y-m-d H:i') }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Staff</dt>
            <dd class="font-medium">{{ $ticket->assignee?->name ?? '—' }}</dd>
        </div>
    </dl>
    <div class="mt-4 text-sm">
        <p class="text-slate-500 mb-1">{{ __('tickets.description') }}</p>
        <p class="whitespace-pre-wrap">{{ $ticket->description }}</p>
    </div>
</div>

@if ($ticket->issueAttachments->isNotEmpty())
<div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
    <h2 class="font-medium mb-3">{{ __('tickets.issue_photos') }}</h2>
    <div class="flex flex-wrap gap-3">
        @foreach ($ticket->issueAttachments as $att)
            <a href="{{ route('attachments.show', $att) }}" target="_blank" class="block w-28 h-28 rounded-lg overflow-hidden border border-slate-200 bg-slate-100">
                <img src="{{ route('attachments.show', $att) }}" alt="" class="w-full h-full object-cover">
            </a>
        @endforeach
    </div>
</div>
@endif

@if ($ticket->resolutionAttachments->isNotEmpty())
<div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
    <h2 class="font-medium mb-3">{{ __('tickets.evidence') }}</h2>
    <div class="flex flex-wrap gap-3">
        @foreach ($ticket->resolutionAttachments as $att)
            <a href="{{ route('attachments.show', $att) }}" target="_blank" class="block w-28 h-28 rounded-lg overflow-hidden border border-slate-200 bg-slate-100">
                <img src="{{ route('attachments.show', $att) }}" alt="" class="w-full h-full object-cover">
            </a>
        @endforeach
    </div>
</div>
@endif

<div class="bg-white rounded-xl border border-slate-200 p-6">
    <h2 class="font-medium mb-4">{{ __('tickets.history') }}</h2>
    <ol class="space-y-3 text-sm">
        @foreach ($ticket->statusHistories as $h)
            <li class="flex gap-3 border-l-2 border-slate-200 pl-4">
                <div>
                    <p class="font-medium">
                        {{ $h->previous_status?->label() ?? '—' }} → {{ $h->new_status->label() }}
                    </p>
                    <p class="text-slate-500">{{ $h->changer?->name }} · {{ $h->created_at?->format('Y-m-d H:i') }}</p>
                    @if ($h->note)
                        <p class="mt-1 text-slate-700">{{ $h->note }}</p>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</div>
@endsection

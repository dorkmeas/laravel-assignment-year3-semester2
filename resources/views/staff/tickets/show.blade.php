@extends('layouts.app')
@section('title', $ticket->ticket_number)
@section('sidebar')
<a href="{{ route('staff.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.dashboard') }}</a>
<a href="{{ route('staff.tickets.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.assigned') }}</a>
@endsection
@section('content')
<div class="bg-white rounded-xl border p-6 mb-6">
<p class="text-sm text-slate-500">{{ $ticket->ticket_number }}</p>
<h1 class="text-2xl font-semibold">{{ $ticket->title }}</h1>
<p class="mt-2 text-sm"><span class="px-2 py-0.5 rounded-full text-xs {{ $ticket->status->badgeClass() }}">{{ $ticket->status->label() }}</span></p>
<p class="mt-4 whitespace-pre-wrap text-sm">{{ $ticket->description }}</p>
<p class="mt-2 text-sm text-slate-600">{{ __('tickets.location') }}: {{ $ticket->location }}</p>
</div>
@if($ticket->issueAttachments->count())
<div class="bg-white rounded-xl border p-6 mb-6">
<h2 class="font-medium mb-3">{{ __('tickets.issue_photos') }}</h2>
<div class="flex flex-wrap gap-2">
@foreach($ticket->issueAttachments as $a)
<a href="{{ route('attachments.show',$a) }}" target="_blank"><img src="{{ route('attachments.show',$a) }}" class="w-24 h-24 object-cover rounded-lg border"></a>
@endforeach
</div></div>
@endif
@if($ticket->status === \App\Enums\TicketStatus::Assigned)
<form method="POST" action="{{ route('staff.tickets.start',$ticket) }}" class="mb-4">@csrf
<button class="rounded-lg bg-indigo-600 text-white px-4 py-2 text-sm">Start work (In Progress)</button>
</form>
@endif
@if(in_array($ticket->status, [\App\Enums\TicketStatus::Assigned, \App\Enums\TicketStatus::InProgress]))
<form method="POST" action="{{ route('staff.tickets.resolve',$ticket) }}" enctype="multipart/form-data" class="bg-white rounded-xl border p-6 space-y-3">
@csrf
<label class="block text-sm font-medium">Note</label>
<textarea name="note" rows="3" class="w-full rounded-lg border-slate-300"></textarea>
<label class="block text-sm font-medium">{{ __('tickets.evidence') }}</label>
<input type="file" name="evidence[]" accept="image/*" multiple>
<button class="rounded-lg bg-emerald-600 text-white px-4 py-2 text-sm">Mark Resolved</button>
</form>
@endif
<div class="bg-white rounded-xl border p-6 mt-6">
<h2 class="font-medium mb-3">{{ __('tickets.history') }}</h2>
@foreach($ticket->statusHistories as $h)
<p class="text-sm mb-2">{{ $h->previous_status?->label() ?? '—' }} → {{ $h->new_status->label() }} · {{ $h->changer?->name }} · {{ $h->created_at?->format('Y-m-d H:i') }}
@if($h->note)<br><span class="text-slate-600">{{ $h->note }}</span>@endif</p>
@endforeach
</div>
@endsection

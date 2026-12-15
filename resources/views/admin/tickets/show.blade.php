@extends('layouts.app')
@section('title', $ticket->ticket_number)
@section('sidebar')
<a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.dashboard') }}</a>
<a href="{{ route('admin.tickets.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.tickets') }}</a>
@endsection
@section('content')
<div class="bg-white rounded-xl border p-6 mb-6">
<p class="text-sm text-slate-500">{{ $ticket->ticket_number }}</p>
<h1 class="text-2xl font-semibold">{{ $ticket->title }}</h1>
<span class="inline-flex mt-2 px-2 py-0.5 rounded-full text-xs {{ $ticket->status->badgeClass() }}">{{ $ticket->status->label() }}</span>
<p class="mt-4 whitespace-pre-wrap text-sm">{{ $ticket->description }}</p>
<p class="text-sm mt-2">{{ $ticket->location }} · {{ $ticket->student?->name }}</p>
</div>
@if($ticket->status === \App\Enums\TicketStatus::Submitted)
<form method="POST" action="{{ route('admin.tickets.review',$ticket) }}" class="mb-4">@csrf
<button class="rounded-lg bg-amber-600 text-white px-4 py-2 text-sm">Mark Under Review</button>
</form>
@endif
@if(in_array($ticket->status, [\App\Enums\TicketStatus::Submitted, \App\Enums\TicketStatus::UnderReview, \App\Enums\TicketStatus::Assigned]))
<form method="POST" action="{{ route('admin.tickets.assign',$ticket) }}" class="bg-white rounded-xl border p-6 mb-4 space-y-3">
@csrf
<label class="block text-sm font-medium">Assign staff</label>
<select name="staff_id" required class="w-full rounded-lg border-slate-300">
@foreach($staff as $s)
<option value="{{ $s->id }}" @selected($ticket->assigned_to==$s->id)>{{ $s->name }}</option>
@endforeach
</select>
<textarea name="note" rows="2" class="w-full rounded-lg border-slate-300" placeholder="Note"></textarea>
<button class="rounded-lg bg-blue-600 text-white px-4 py-2 text-sm">Assign</button>
</form>
@endif
@if($ticket->status === \App\Enums\TicketStatus::Resolved)
<form method="POST" action="{{ route('admin.tickets.close',$ticket) }}">@csrf
<button class="rounded-lg bg-slate-800 text-white px-4 py-2 text-sm">Close ticket</button>
</form>
@endif
<div class="bg-white rounded-xl border p-6 mt-6">
<h2 class="font-medium mb-3">{{ __('tickets.history') }}</h2>
@foreach($ticket->statusHistories as $h)
<p class="text-sm mb-2">{{ $h->previous_status?->label() ?? '—' }} → {{ $h->new_status->label() }} · {{ $h->changer?->name }} · {{ $h->created_at?->format('Y-m-d H:i') }}</p>
@endforeach
</div>
@endsection

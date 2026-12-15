@extends('layouts.app')
@section('title', __('navigation.tickets'))
@section('sidebar')
<a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.dashboard') }}</a>
<a href="{{ route('admin.tickets.index') }}" class="block px-3 py-2 rounded-lg bg-slate-800">{{ __('navigation.tickets') }}</a>
@endsection
@section('content')
<h1 class="text-2xl font-semibold mb-6">{{ __('navigation.tickets') }}</h1>
<form class="mb-4 flex flex-wrap gap-2" method="GET">
<input type="search" name="q" value="{{ request('q') }}" class="rounded-lg border-slate-300 text-sm" placeholder="Search">
<select name="status" class="rounded-lg border-slate-300 text-sm">
<option value="">All</option>
@foreach(\App\Enums\TicketStatus::cases() as $st)
<option value="{{ $st->value }}" @selected(request('status')===$st->value)>{{ $st->label() }}</option>
@endforeach
</select>
<button class="rounded-lg border px-3 py-1.5 text-sm">Filter</button>
</form>
<div class="bg-white rounded-xl border overflow-x-auto">
<table class="min-w-full text-sm">
<thead class="bg-slate-50 text-left"><tr><th class="px-4 py-3">Ref</th><th class="px-4 py-3">Title</th><th class="px-4 py-3">Student</th><th class="px-4 py-3">Staff</th><th class="px-4 py-3">Status</th></tr></thead>
<tbody class="divide-y">
@foreach($tickets as $t)
<tr>
<td class="px-4 py-3"><a href="{{ route('admin.tickets.show',$t) }}" class="font-medium hover:underline">{{ $t->ticket_number }}</a></td>
<td class="px-4 py-3">{{ $t->title }}</td>
<td class="px-4 py-3">{{ $t->student?->name }}</td>
<td class="px-4 py-3">{{ $t->assignee?->name ?? '—' }}</td>
<td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs {{ $t->status->badgeClass() }}">{{ $t->status->label() }}</span></td>
</tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $tickets->links() }}</div>
@endsection

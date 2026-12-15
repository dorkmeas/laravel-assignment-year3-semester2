@extends('layouts.app')
@section('title', __('navigation.assigned'))
@section('sidebar')
<a href="{{ route('staff.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.dashboard') }}</a>
<a href="{{ route('staff.tickets.index') }}" class="block px-3 py-2 rounded-lg bg-slate-800">{{ __('navigation.assigned') }}</a>
@endsection
@section('content')
<h1 class="text-2xl font-semibold mb-6">{{ __('navigation.assigned') }}</h1>
<div class="bg-white rounded-xl border overflow-x-auto">
<table class="min-w-full text-sm">
<thead class="bg-slate-50 text-left"><tr><th class="px-4 py-3">Ref</th><th class="px-4 py-3">Title</th><th class="px-4 py-3">Location</th><th class="px-4 py-3">Status</th></tr></thead>
<tbody class="divide-y">
@foreach($tickets as $t)
<tr>
<td class="px-4 py-3"><a href="{{ route('staff.tickets.show',$t) }}" class="font-medium hover:underline">{{ $t->ticket_number }}</a></td>
<td class="px-4 py-3">{{ $t->title }}</td>
<td class="px-4 py-3">{{ $t->location }}</td>
<td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs {{ $t->status->badgeClass() }}">{{ $t->status->label() }}</span></td>
</tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $tickets->links() }}</div>
@endsection

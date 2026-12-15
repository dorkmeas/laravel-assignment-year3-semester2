@extends('layouts.app')
@section('title', __('navigation.dashboard'))
@section('sidebar')
<a href="{{ route('staff.dashboard') }}" class="block px-3 py-2 rounded-lg bg-slate-800">{{ __('navigation.dashboard') }}</a>
<a href="{{ route('staff.tickets.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.assigned') }}</a>
@endsection
@section('content')
<h1 class="text-2xl font-semibold mb-6">{{ __('navigation.dashboard') }}</h1>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
@foreach([['New',$counts['new']],['In progress',$counts['in_progress']],['Resolved',$counts['resolved']],['Total',$counts['assigned']]] as [$l,$v])
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-sm text-slate-500">{{ $l }}</p><p class="text-2xl font-semibold">{{ $v }}</p></div>
@endforeach
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<table class="min-w-full text-sm">
<thead class="bg-slate-50 text-left"><tr><th class="px-4 py-3">Ref</th><th class="px-4 py-3">Title</th><th class="px-4 py-3">Status</th></tr></thead>
<tbody class="divide-y">
@forelse($tickets as $t)
<tr><td class="px-4 py-3"><a class="font-medium hover:underline" href="{{ route('staff.tickets.show',$t) }}">{{ $t->ticket_number }}</a></td>
<td class="px-4 py-3">{{ $t->title }}</td>
<td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs {{ $t->status->badgeClass() }}">{{ $t->status->label() }}</span></td></tr>
@empty
<tr><td colspan="3" class="px-4 py-8 text-center text-slate-500">No assigned tickets.</td></tr>
@endforelse
</tbody></table></div>
@endsection

@extends('layouts.app')
@section('title', __('navigation.dashboard'))
@section('sidebar')
<a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg bg-slate-800">{{ __('navigation.dashboard') }}</a>
<a href="{{ route('admin.tickets.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.tickets') }}</a>
@endsection
@section('content')
<h1 class="text-2xl font-semibold mb-6">{{ __('navigation.dashboard') }}</h1>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
<div class="bg-white rounded-xl border p-4"><p class="text-sm text-slate-500">Total</p><p class="text-2xl font-semibold">{{ $summary['total'] }}</p></div>
<div class="bg-white rounded-xl border p-4"><p class="text-sm text-slate-500">Awaiting</p><p class="text-2xl font-semibold">{{ $awaiting }}</p></div>
<div class="bg-white rounded-xl border p-4"><p class="text-sm text-slate-500">Pending</p><p class="text-2xl font-semibold">{{ $summary['pending'] }}</p></div>
<div class="bg-white rounded-xl border p-4"><p class="text-sm text-slate-500">Resolved</p><p class="text-2xl font-semibold">{{ $summary['resolved'] }}</p></div>
</div>
<div class="bg-white rounded-xl border overflow-hidden">
<table class="min-w-full text-sm">
<thead class="bg-slate-50 text-left"><tr><th class="px-4 py-3">Ref</th><th class="px-4 py-3">Title</th><th class="px-4 py-3">Student</th><th class="px-4 py-3">Status</th></tr></thead>
<tbody class="divide-y">
@foreach($recent as $t)
<tr>
<td class="px-4 py-3"><a href="{{ route('admin.tickets.show',$t) }}" class="font-medium hover:underline">{{ $t->ticket_number }}</a></td>
<td class="px-4 py-3">{{ $t->title }}</td>
<td class="px-4 py-3">{{ $t->student?->name }}</td>
<td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs {{ $t->status->badgeClass() }}">{{ $t->status->label() }}</span></td>
</tr>
@endforeach
</tbody></table></div>
@endsection

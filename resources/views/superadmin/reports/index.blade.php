@extends('layouts.app')
@section('title', __('navigation.reports'))
@section('sidebar')
<a href="{{ route('superadmin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.dashboard') }}</a>
<a href="{{ route('superadmin.reports.index') }}" class="block px-3 py-2 rounded-lg bg-slate-800">{{ __('navigation.reports') }}</a>
@endsection
@section('content')
<div class="flex flex-wrap justify-between gap-3 mb-6">
<h1 class="text-2xl font-semibold">{{ __('navigation.reports') }}</h1>
<div class="flex gap-2">
<a href="{{ route('superadmin.reports.export.csv', request()->query()) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">{{ __('reports.export_csv') }}</a>
<a href="{{ route('superadmin.reports.export.pdf', request()->query()) }}" class="rounded-lg bg-slate-900 text-white px-4 py-2 text-sm">{{ __('reports.export_pdf') }}</a>
</div>
</div>
<form method="GET" class="mb-6 flex flex-wrap gap-2">
<input type="date" name="from" value="{{ $from->toDateString() }}" class="rounded-lg border-slate-300 text-sm">
<input type="date" name="to" value="{{ $to->toDateString() }}" class="rounded-lg border-slate-300 text-sm">
<button class="rounded-lg bg-slate-900 text-white px-3 py-1.5 text-sm">Apply</button>
</form>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
<div class="bg-white rounded-xl border p-4"><p class="text-sm text-slate-500">{{ __('reports.total_tickets') }}</p><p class="text-2xl font-semibold">{{ $summary['total'] }}</p></div>
<div class="bg-white rounded-xl border p-4"><p class="text-sm text-slate-500">{{ __('reports.resolved') }}</p><p class="text-2xl font-semibold">{{ $summary['resolved'] }}</p></div>
<div class="bg-white rounded-xl border p-4"><p class="text-sm text-slate-500">{{ __('reports.pending') }}</p><p class="text-2xl font-semibold">{{ $summary['pending'] }}</p></div>
<div class="bg-white rounded-xl border p-4"><p class="text-sm text-slate-500">{{ __('reports.avg_resolution_hours') }}</p><p class="text-2xl font-semibold">{{ $summary['avg_resolution_hours'] ?? '—' }}</p></div>
</div>
<div class="bg-white rounded-xl border p-6">
<h2 class="font-medium mb-3">{{ __('reports.by_status') }}</h2>
<ul class="text-sm space-y-1">
@foreach($summary['by_status'] as $st => $cnt)
<li class="flex justify-between"><span>{{ $st }}</span><span>{{ $cnt }}</span></li>
@endforeach
</ul>
</div>
@endsection

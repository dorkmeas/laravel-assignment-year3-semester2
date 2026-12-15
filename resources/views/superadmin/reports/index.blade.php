@extends('layouts.app')

@section('title', __('navigation.reports'))

@section('sidebar')
    <a href="{{ route('superadmin.dashboard') }}" class="nav-link">{{ __('navigation.dashboard') }}</a>
    <a href="{{ route('superadmin.users.index') }}" class="nav-link">{{ __('navigation.users') }}</a>
    <a href="{{ route('superadmin.categories.index') }}" class="nav-link">{{ __('navigation.categories') }}</a>
    <a href="{{ route('superadmin.reports.index') }}" class="nav-link-active">{{ __('navigation.reports') }}</a>
    <a href="{{ route('admin.tickets.index') }}" class="nav-link">{{ __('navigation.tickets') }}</a>
@endsection

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mb-6">
    <h1 class="page-title">{{ __('navigation.reports') }}</h1>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('superadmin.reports.export.csv', request()->query()) }}" class="btn-secondary text-sm">{{ __('reports.export_csv') }}</a>
        <a href="{{ route('superadmin.reports.export.pdf', request()->query()) }}" class="btn-primary text-sm">{{ __('reports.export_pdf') }}</a>
    </div>
</div>

<form method="GET" class="mb-6 flex flex-wrap gap-2 items-end">
    <div>
        <label class="form-label" for="from">From</label>
        <input id="from" type="date" name="from" value="{{ $from->toDateString() }}" class="form-input">
    </div>
    <div>
        <label class="form-label" for="to">To</label>
        <input id="to" type="date" name="to" value="{{ $to->toDateString() }}" class="form-input">
    </div>
    <button type="submit" class="btn-primary">Apply</button>
</form>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-8">
    <div class="stat-card"><p class="stat-label">{{ __('reports.total_tickets') }}</p><p class="stat-value">{{ $summary['total'] }}</p></div>
    <div class="stat-card"><p class="stat-label">{{ __('reports.resolved') }}</p><p class="stat-value">{{ $summary['resolved'] }}</p></div>
    <div class="stat-card"><p class="stat-label">{{ __('reports.pending') }}</p><p class="stat-value">{{ $summary['pending'] }}</p></div>
    <div class="stat-card"><p class="stat-label">{{ __('reports.avg_resolution_hours') }}</p><p class="stat-value">{{ $summary['avg_resolution_hours'] ?? '—' }}</p></div>
</div>

<div class="card card-body">
    <h2 class="section-title mb-4">{{ __('reports.by_status') }}</h2>
    <ul class="text-sm space-y-2">
        @foreach ($summary['by_status'] as $st => $cnt)
            <li class="flex justify-between"><span class="text-[#6e6e73]">{{ $st }}</span><span class="font-medium">{{ $cnt }}</span></li>
        @endforeach
    </ul>
</div>
@endsection

@extends('layouts.app')

@section('title', __('navigation.tickets'))

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="nav-link">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
        {{ __('navigation.dashboard') }}
    </a>
    <a href="{{ route('admin.tickets.index') }}" class="nav-link-active">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
        {{ __('navigation.tickets') }}
    </a>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="page-title">{{ __('navigation.tickets') }}</h1>
</div>

<form method="GET" class="mb-5 flex flex-wrap gap-2">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search..." class="form-input w-full sm:w-auto sm:min-w-[12rem]">
    <select name="status" class="form-select w-full sm:w-auto">
        <option value="">All statuses</option>
        @foreach (\App\Enums\TicketStatus::cases() as $st)
            <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn-secondary">Filter</button>
</form>

<div class="table-wrap overflow-x-auto">
    <table class="data-table">
        <thead>
            <tr>
                <th>Ref</th>
                <th>Title</th>
                <th class="hidden md:table-cell">Student</th>
                <th>Status</th>
                <th class="hidden sm:table-cell">Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tickets as $t)
                <tr>
                    <td><a href="{{ route('admin.tickets.show', $t) }}" class="font-medium text-[#0071e3] hover:underline">{{ $t->ticket_number }}</a></td>
                    <td class="max-w-[10rem] truncate">{{ $t->title }}</td>
                    <td class="hidden md:table-cell">{{ $t->student?->name }}</td>
                    <td><span class="badge {{ $t->status->badgeClass() }}">{{ $t->status->label() }}</span></td>
                    <td class="hidden sm:table-cell text-[#6e6e73] whitespace-nowrap">{{ $t->created_at?->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-[#6e6e73]">No tickets found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (method_exists($tickets, 'links'))
    <div class="mt-4">{{ $tickets->withQueryString()->links() }}</div>
@endif
@endsection

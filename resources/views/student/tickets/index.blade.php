@extends('layouts.app')

@section('title', __('navigation.my_tickets'))

@section('sidebar')
    <a href="{{ route('student.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.dashboard') }}</a>
    <a href="{{ route('student.tickets.index') }}" class="block px-3 py-2 rounded-lg bg-slate-800">{{ __('navigation.my_tickets') }}</a>
    <a href="{{ route('student.tickets.create') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.new_ticket') }}</a>
@endsection

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mb-6">
    <h1 class="text-2xl font-semibold">{{ __('navigation.my_tickets') }}</h1>
    <a href="{{ route('student.tickets.create') }}" class="rounded-lg bg-slate-900 text-white px-4 py-2 text-sm font-medium">{{ __('navigation.new_ticket') }}</a>
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search..." class="rounded-lg border-slate-300 text-sm">
    <select name="status" class="rounded-lg border-slate-300 text-sm">
        <option value="">All statuses</option>
        @foreach (\App\Enums\TicketStatus::cases() as $st)
            <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
        @endforeach
    </select>
    <button class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">Filter</button>
</form>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-600">
            <tr>
                <th class="px-4 py-3">{{ __('tickets.reference') }}</th>
                <th class="px-4 py-3">{{ __('tickets.title') }}</th>
                <th class="px-4 py-3">{{ __('tickets.category') }}</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($tickets as $ticket)
                <tr>
                    <td class="px-4 py-3">
                        <a class="font-medium hover:underline" href="{{ route('student.tickets.show', $ticket) }}">{{ $ticket->ticket_number }}</a>
                    </td>
                    <td class="px-4 py-3">{{ $ticket->title }}</td>
                    <td class="px-4 py-3">{{ $ticket->category?->localizedName() }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $ticket->status->badgeClass() }}">{{ $ticket->status->label() }}</span>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ optional($ticket->submitted_at)->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No tickets found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $tickets->links() }}</div>
@endsection

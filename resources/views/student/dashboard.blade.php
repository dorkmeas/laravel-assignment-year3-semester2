@extends('layouts.app')

@section('title', __('navigation.dashboard') . ' — CampusDesk')

@section('sidebar')
    <a href="{{ route('student.dashboard') }}" class="block px-3 py-2 rounded-lg bg-slate-800">{{ __('navigation.dashboard') }}</a>
    <a href="{{ route('student.tickets.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.my_tickets') }}</a>
    <a href="{{ route('student.tickets.create') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.new_ticket') }}</a>
@endsection

@section('content')
<h1 class="text-2xl font-semibold mb-6">{{ __('navigation.dashboard') }}</h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    @foreach ([
        ['label' => 'Total', 'value' => $counts['total']],
        ['label' => __('tickets.status.submitted'), 'value' => $counts['submitted']],
        ['label' => 'Active', 'value' => $counts['in_progress']],
        ['label' => __('tickets.status.resolved'), 'value' => $counts['resolved']],
    ] as $card)
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <p class="text-sm text-slate-500">{{ $card['label'] }}</p>
            <p class="text-2xl font-semibold mt-1">{{ $card['value'] }}</p>
        </div>
    @endforeach
</div>

<div class="flex justify-between items-center mb-4">
    <h2 class="text-lg font-medium">{{ __('navigation.my_tickets') }}</h2>
    <a href="{{ route('student.tickets.create') }}"
       class="inline-flex items-center rounded-lg bg-slate-900 text-white px-4 py-2 text-sm font-medium hover:bg-slate-800">
        {{ __('navigation.new_ticket') }}
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 text-left">
            <tr>
                <th class="px-4 py-3">{{ __('tickets.reference') }}</th>
                <th class="px-4 py-3">{{ __('tickets.title') }}</th>
                <th class="px-4 py-3">{{ __('tickets.category') }}</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($tickets as $ticket)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <a href="{{ route('student.tickets.show', $ticket) }}" class="text-slate-900 font-medium hover:underline">
                            {{ $ticket->ticket_number }}
                        </a>
                    </td>
                    <td class="px-4 py-3">{{ $ticket->title }}</td>
                    <td class="px-4 py-3">{{ $ticket->category?->localizedName() }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $ticket->status->badgeClass() }}">
                            {{ $ticket->status->label() }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-slate-500">No tickets yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

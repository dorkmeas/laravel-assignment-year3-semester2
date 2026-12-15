@extends('layouts.app')
@section('title', __('navigation.dashboard'))
@section('sidebar')
<a href="{{ route('superadmin.dashboard') }}" class="block px-3 py-2 rounded-lg bg-slate-800">{{ __('navigation.dashboard') }}</a>
<a href="{{ route('superadmin.users.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.users') }}</a>
<a href="{{ route('superadmin.categories.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.categories') }}</a>
<a href="{{ route('superadmin.reports.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.reports') }}</a>
<a href="{{ route('admin.tickets.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.tickets') }}</a>
@endsection
@section('content')
<h1 class="text-2xl font-semibold mb-6">Super Admin · {{ __('navigation.dashboard') }}</h1>
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
@foreach([['Users',$users['total']],['Students',$users['students']],['Staff',$users['staff']],['Tickets',$summary['total']],['Pending',$summary['pending']]] as [$l,$v])
<div class="bg-white rounded-xl border p-4"><p class="text-sm text-slate-500">{{ $l }}</p><p class="text-2xl font-semibold">{{ $v }}</p></div>
@endforeach
</div>
<div class="grid md:grid-cols-2 gap-6">
<div class="bg-white rounded-xl border p-6">
<h2 class="font-medium mb-3">Monthly trends</h2>
<ul class="text-sm space-y-1">
@foreach($trends['labels'] as $i => $label)
<li class="flex justify-between"><span>{{ $label }}</span><span class="font-medium">{{ $trends['data'][$i] }}</span></li>
@endforeach
</ul>
</div>
<div class="bg-white rounded-xl border p-6">
<h2 class="font-medium mb-3">Staff performance</h2>
<ul class="text-sm space-y-2">
@foreach($staffPerf as $s)
<li>{{ $s->name }} — assigned {{ $s->assigned_count }}, resolved {{ $s->resolved_count }}, pending {{ $s->pending_count }}</li>
@endforeach
</ul>
</div>
</div>
@endsection

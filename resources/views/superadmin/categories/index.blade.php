@extends('layouts.app')
@section('title', __('navigation.categories'))
@section('sidebar')
<a href="{{ route('superadmin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.dashboard') }}</a>
<a href="{{ route('superadmin.users.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.users') }}</a>
<a href="{{ route('superadmin.categories.index') }}" class="block px-3 py-2 rounded-lg bg-slate-800">{{ __('navigation.categories') }}</a>
<a href="{{ route('superadmin.reports.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.reports') }}</a>
@endsection
@section('content')
<h1 class="text-2xl font-semibold mb-6">{{ __('navigation.categories') }}</h1>
<form method="POST" action="{{ route('superadmin.categories.store') }}" class="bg-white rounded-xl border p-4 mb-6 grid sm:grid-cols-2 gap-3">
@csrf
<input name="name_en" placeholder="Name (EN)" required class="rounded-lg border-slate-300">
<input name="name_km" placeholder="Name (KM)" required class="rounded-lg border-slate-300">
<button class="rounded-lg bg-slate-900 text-white px-4 py-2 sm:col-span-2">Add category</button>
</form>
<div class="bg-white rounded-xl border divide-y">
@foreach($categories as $c)
<div class="p-4 flex justify-between items-center text-sm">
<div>
<p class="font-medium">{{ $c->name_en }} / {{ $c->name_km }}</p>
<p class="text-slate-500">{{ $c->is_active ? 'Active' : 'Inactive' }}</p>
</div>
</div>
@endforeach
</div>
@endsection

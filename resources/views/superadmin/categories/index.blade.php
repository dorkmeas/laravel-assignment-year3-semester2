@extends('layouts.app')

@section('title', __('navigation.categories'))

@section('sidebar')
    <a href="{{ route('superadmin.dashboard') }}" class="nav-link">{{ __('navigation.dashboard') }}</a>
    <a href="{{ route('superadmin.users.index') }}" class="nav-link">{{ __('navigation.users') }}</a>
    <a href="{{ route('superadmin.categories.index') }}" class="nav-link-active">{{ __('navigation.categories') }}</a>
    <a href="{{ route('superadmin.reports.index') }}" class="nav-link">{{ __('navigation.reports') }}</a>
    <a href="{{ route('admin.tickets.index') }}" class="nav-link">{{ __('navigation.tickets') }}</a>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="page-title">{{ __('navigation.categories') }}</h1>
</div>

<form method="POST" action="{{ route('superadmin.categories.store') }}" class="card card-body mb-6 max-w-xl space-y-4">
    @csrf
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="form-label" for="name_en">Name (EN)</label>
            <input id="name_en" name="name_en" required class="form-input" value="{{ old('name_en') }}">
        </div>
        <div>
            <label class="form-label" for="name_km">Name (KM)</label>
            <input id="name_km" name="name_km" required class="form-input" value="{{ old('name_km') }}">
        </div>
    </div>
    <button type="submit" class="btn-primary">Add category</button>
</form>

<div class="space-y-3">
    @foreach ($categories as $c)
        <div class="card card-body flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="font-medium">{{ $c->name_en }} · {{ $c->name_km }}</p>
                <p class="text-sm text-[#6e6e73]">{{ $c->is_active ? 'Active' : 'Inactive' }}</p>
            </div>
            <form method="POST" action="{{ route('superadmin.categories.update', $c) }}" class="flex flex-wrap items-center gap-2">
                @csrf
                @method('PUT')
                <input type="hidden" name="name_en" value="{{ $c->name_en }}">
                <input type="hidden" name="name_km" value="{{ $c->name_km }}">
                <input type="hidden" name="is_active" value="{{ $c->is_active ? '0' : '1' }}">
                <button type="submit" class="btn-secondary text-sm">
                    {{ $c->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
        </div>
    @endforeach
</div>
@endsection

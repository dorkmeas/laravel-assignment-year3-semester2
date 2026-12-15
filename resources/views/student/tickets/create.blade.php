@extends('layouts.app')

@section('title', __('navigation.new_ticket'))

@section('sidebar')
    <a href="{{ route('student.dashboard') }}" class="nav-link">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
        {{ __('navigation.dashboard') }}
    </a>
    <a href="{{ route('student.tickets.index') }}" class="nav-link">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
        {{ __('navigation.my_tickets') }}
    </a>
    <a href="{{ route('student.tickets.create') }}" class="nav-link-active">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        {{ __('navigation.new_ticket') }}
    </a>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="page-title">{{ __('navigation.new_ticket') }}</h1>
</div>

<form method="POST" action="{{ route('student.tickets.store') }}" enctype="multipart/form-data" class="max-w-2xl card card-body space-y-5">
    @csrf
    <div>
        <label class="form-label" for="title">{{ __('tickets.title') }}</label>
        <input id="title" type="text" name="title" value="{{ old('title') }}" required maxlength="200" class="form-input">
    </div>
    <div>
        <label class="form-label" for="category_id">{{ __('tickets.category') }}</label>
        <select id="category_id" name="category_id" required class="form-select">
            <option value="">—</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>
                    {{ $cat->localizedName() }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label" for="location">{{ __('tickets.location') }}</label>
        <input id="location" type="text" name="location" value="{{ old('location') }}" required maxlength="255"
               placeholder="Building A, Room 201" class="form-input">
    </div>
    <div>
        <label class="form-label" for="description">{{ __('tickets.description') }}</label>
        <textarea id="description" name="description" rows="5" required maxlength="5000" class="form-input">{{ old('description') }}</textarea>
    </div>
    <div>
        <label class="form-label" for="images">{{ __('tickets.issue_photos') }} <span class="font-normal text-[#6e6e73]">(JPG/PNG/WEBP, max 5MB)</span></label>
        <input id="images" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple
               class="block w-full text-sm text-[#6e6e73] file:mr-4 file:rounded-xl file:border-0 file:bg-[#f5f5f7] file:px-4 file:py-2 file:text-sm file:font-medium file:text-[#1d1d1f] hover:file:bg-[#e8e8ed]">
    </div>
    <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="btn-primary">{{ __('tickets.submit') }}</button>
        <a href="{{ route('student.tickets.index') }}" class="btn-secondary">Cancel</a>
    </div>
</form>
@endsection

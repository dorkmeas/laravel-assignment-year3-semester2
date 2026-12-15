@extends('layouts.app')

@section('title', __('navigation.new_ticket'))

@section('sidebar')
    <a href="{{ route('student.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.dashboard') }}</a>
    <a href="{{ route('student.tickets.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.my_tickets') }}</a>
    <a href="{{ route('student.tickets.create') }}" class="block px-3 py-2 rounded-lg bg-slate-800">{{ __('navigation.new_ticket') }}</a>
@endsection

@section('content')
<h1 class="text-2xl font-semibold mb-6">{{ __('navigation.new_ticket') }}</h1>

<form method="POST" action="{{ route('student.tickets.store') }}" enctype="multipart/form-data"
      class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 space-y-5">
    @csrf
    <div>
        <label class="block text-sm font-medium mb-1">{{ __('tickets.title') }}</label>
        <input type="text" name="title" value="{{ old('title') }}" required maxlength="200"
               class="w-full rounded-lg border-slate-300 shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">{{ __('tickets.category') }}</label>
        <select name="category_id" required class="w-full rounded-lg border-slate-300 shadow-sm">
            <option value="">—</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>
                    {{ $cat->localizedName() }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">{{ __('tickets.location') }}</label>
        <input type="text" name="location" value="{{ old('location') }}" required maxlength="255"
               placeholder="Building A, Room 201"
               class="w-full rounded-lg border-slate-300 shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">{{ __('tickets.description') }}</label>
        <textarea name="description" rows="5" required maxlength="5000"
                  class="w-full rounded-lg border-slate-300 shadow-sm">{{ old('description') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">{{ __('tickets.issue_photos') }} (JPG/PNG/WEBP, max 5MB each)</label>
        <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple
               class="w-full text-sm">
    </div>
    <button type="submit" class="rounded-lg bg-slate-900 text-white px-5 py-2.5 font-medium hover:bg-slate-800">
        {{ __('tickets.submit') }}
    </button>
</form>
@endsection

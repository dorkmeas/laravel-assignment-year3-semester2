@extends('layouts.app')

@section('title', 'Edit user')

@section('content')
<div class="mb-6">
    <h1 class="page-title">Edit user</h1>
</div>

<form method="POST" action="{{ route('superadmin.users.update', $user) }}" class="max-w-lg card card-body space-y-5">
    @csrf
    @method('PUT')
    <div>
        <label class="form-label" for="name">Name</label>
        <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="form-input">
    </div>
    <div>
        <label class="form-label" for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input">
    </div>
    <div>
        <label class="form-label" for="password">Password <span class="font-normal text-muted">(leave blank to keep)</span></label>
        <div class="relative">
            <input id="password" type="password" name="password" class="form-input pr-11" autocomplete="new-password">
            <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Show password">
                <svg data-icon="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <svg data-icon="hide" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
            </button>
        </div>
    </div>
    <div>
        <label class="form-label" for="password_confirmation">Confirm password</label>
        <div class="relative">
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-input pr-11" autocomplete="new-password">
            <button type="button" class="password-toggle" data-password-toggle="password_confirmation" aria-label="Show password">
                <svg data-icon="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <svg data-icon="hide" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
            </button>
        </div>
    </div>
    <div>
        <label class="form-label" for="role">Role</label>
        <select id="role" name="role" required class="form-select">
            @foreach (\App\Enums\UserRole::cases() as $role)
                <option value="{{ $role->value }}" @selected(old('role', $user->role?->value) === $role->value)>{{ $role->label() }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label" for="preferred_language">Preferred language</label>
        <select id="preferred_language" name="preferred_language" required class="form-select">
            <option value="km" @selected(old('preferred_language', $user->preferred_language) === 'km')>ខ្មែរ</option>
            <option value="en" @selected(old('preferred_language', $user->preferred_language) === 'en')>English</option>
        </select>
    </div>
    <label class="inline-flex items-center gap-2 text-sm text-muted">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="rounded-md border-input-border">
        Active
    </label>
    <div class="flex flex-wrap gap-3">
        <button type="submit" class="btn-primary">Save</button>
        <a href="{{ route('superadmin.users.index') }}" class="btn-secondary">Cancel</a>
    </div>
</form>

<form method="POST" action="{{ route('superadmin.users.destroy', $user) }}" class="max-w-lg mt-6"
      onsubmit="return confirm('Delete this user permanently?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-danger">Delete user</button>
</form>
@endsection

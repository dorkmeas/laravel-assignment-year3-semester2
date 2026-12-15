@extends('layouts.app')
@section('title', 'Edit user')
@section('sidebar')
<a href="{{ route('superadmin.users.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.users') }}</a>
@endsection
@section('content')
<h1 class="text-2xl font-semibold mb-6">Edit {{ $user->name }}</h1>
<form method="POST" action="{{ route('superadmin.users.update',$user) }}" class="max-w-lg bg-white rounded-xl border p-6 space-y-4">
@csrf @method('PUT')
<input name="name" required class="w-full rounded-lg border-slate-300" value="{{ old('name',$user->name) }}">
<input name="email" type="email" required class="w-full rounded-lg border-slate-300" value="{{ old('email',$user->email) }}">
<input name="password" type="password" placeholder="New password (optional)" class="w-full rounded-lg border-slate-300">
<input name="password_confirmation" type="password" placeholder="Confirm" class="w-full rounded-lg border-slate-300">
<select name="role" class="w-full rounded-lg border-slate-300" required>
@foreach(\App\Enums\UserRole::cases() as $r)
<option value="{{ $r->value }}" @selected(old('role',$user->role?->value)===$r->value)>{{ $r->label() }}</option>
@endforeach
</select>
<select name="preferred_language" class="w-full rounded-lg border-slate-300">
<option value="km" @selected($user->preferred_language==='km')>ខ្មែរ</option>
<option value="en" @selected($user->preferred_language==='en')>English</option>
</select>
<label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($user->is_active)> Active</label>
<button class="rounded-lg bg-slate-900 text-white px-4 py-2">Update</button>
</form>
@endsection

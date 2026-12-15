@extends('layouts.app')

@section('title', __('navigation.login') . ' — CampusDesk')

@section('content')
<div class="max-w-md mx-auto mt-12">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <h1 class="text-2xl font-semibold text-center mb-6">CampusDesk</h1>
        <p class="text-center text-slate-500 text-sm mb-8">{{ __('navigation.login') }}</p>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1" for="email">{{ __('auth.email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" for="password">{{ __('auth.password_label') }}</label>
                <input id="password" type="password" name="password" required
                       class="w-full rounded-lg border-slate-300 shadow-sm focus:border-slate-500 focus:ring-slate-500">
            </div>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                {{ __('auth.remember') }}
            </label>
            <button type="submit"
                    class="w-full rounded-lg bg-slate-900 text-white py-2.5 font-medium hover:bg-slate-800">
                {{ __('auth.sign_in') }}
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-100 text-xs text-slate-500 space-y-1">
            <p class="font-medium text-slate-600">Demo accounts (password: <code>password</code>)</p>
            <p>superadmin@campusdesk.local</p>
            <p>admin@campusdesk.local</p>
            <p>staff@campusdesk.local</p>
            <p>student@campusdesk.local</p>
        </div>
    </div>
</div>
@endsection

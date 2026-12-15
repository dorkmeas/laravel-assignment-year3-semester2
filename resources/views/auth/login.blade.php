@extends('layouts.app')

@section('title', __('navigation.login') . ' — CampusDesk')

@section('content')
<div class="min-h-[calc(100vh-8rem)] flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <div class="card card-body sm:p-8">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-[#1d1d1f] text-white mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-semibold tracking-tight text-[#1d1d1f]">CampusDesk</h1>
                <p class="mt-1.5 text-sm text-[#6e6e73]">{{ __('navigation.login') }}</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="form-label" for="email">{{ __('auth.email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="form-input" placeholder="name@example.com">
                </div>

                <div>
                    <label class="form-label" for="password">{{ __('auth.password_label') }}</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="form-input pr-11" placeholder="••••••••">
                        <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Show password">
                            <svg data-icon="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <svg data-icon="hide" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <label class="inline-flex items-center gap-2.5 text-sm text-[#6e6e73] cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded-md border-[#d2d2d7] text-[#1d1d1f] focus:ring-[#1d1d1f]">
                    {{ __('auth.remember') }}
                </label>

                <button type="submit" class="btn-primary w-full py-3">
                    {{ __('auth.sign_in') }}
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-[#f0f0f5]">
                <p class="text-xs font-medium text-[#6e6e73] mb-2">Demo accounts · password: <code class="text-[#1d1d1f]">password</code></p>
                <ul class="text-xs text-[#86868b] space-y-1">
                    <li>superadmin@campusdesk.local</li>
                    <li>admin@campusdesk.local</li>
                    <li>staff@campusdesk.local</li>
                    <li>student@campusdesk.local</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

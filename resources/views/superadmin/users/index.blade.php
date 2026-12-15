@extends('layouts.app')
@section('title', __('navigation.users'))
@section('sidebar')
<a href="{{ route('superadmin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.dashboard') }}</a>
<a href="{{ route('superadmin.users.index') }}" class="block px-3 py-2 rounded-lg bg-slate-800">{{ __('navigation.users') }}</a>
<a href="{{ route('superadmin.categories.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.categories') }}</a>
<a href="{{ route('superadmin.reports.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800">{{ __('navigation.reports') }}</a>
@endsection
@section('content')
<div class="flex justify-between mb-6">
<h1 class="text-2xl font-semibold">{{ __('navigation.users') }}</h1>
<a href="{{ route('superadmin.users.create') }}" class="rounded-lg bg-slate-900 text-white px-4 py-2 text-sm">Create user</a>
</div>
<div class="bg-white rounded-xl border overflow-x-auto">
<table class="min-w-full text-sm">
<thead class="bg-slate-50 text-left"><tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Role</th><th class="px-4 py-3">Active</th><th class="px-4 py-3"></th></tr></thead>
<tbody class="divide-y">
@foreach($users as $u)
<tr>
<td class="px-4 py-3">{{ $u->name }}</td>
<td class="px-4 py-3">{{ $u->email }}</td>
<td class="px-4 py-3">{{ $u->role?->label() }}</td>
<td class="px-4 py-3">{{ $u->is_active ? 'Yes' : 'No' }}</td>
<td class="px-4 py-3"><a href="{{ route('superadmin.users.edit',$u) }}" class="text-blue-600 hover:underline">Edit</a></td>
</tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection

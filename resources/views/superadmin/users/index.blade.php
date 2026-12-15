@extends('layouts.app')

@section('title', __('navigation.users'))

@section('sidebar')
    <a href="{{ route('superadmin.dashboard') }}" class="nav-link">{{ __('navigation.dashboard') }}</a>
    <a href="{{ route('superadmin.users.index') }}" class="nav-link-active">{{ __('navigation.users') }}</a>
    <a href="{{ route('superadmin.categories.index') }}" class="nav-link">{{ __('navigation.categories') }}</a>
    <a href="{{ route('superadmin.reports.index') }}" class="nav-link">{{ __('navigation.reports') }}</a>
    <a href="{{ route('admin.tickets.index') }}" class="nav-link">{{ __('navigation.tickets') }}</a>
@endsection

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mb-6">
    <h1 class="page-title">{{ __('navigation.users') }}</h1>
    <a href="{{ route('superadmin.users.create') }}" class="btn-primary text-sm">Create user</a>
</div>

<div class="table-wrap overflow-x-auto">
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th class="hidden sm:table-cell">Email</th>
                <th>Role</th>
                <th>Active</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $u)
                <tr>
                    <td class="font-medium">{{ $u->name }}</td>
                    <td class="hidden sm:table-cell text-[#6e6e73]">{{ $u->email }}</td>
                    <td>{{ $u->role?->label() }}</td>
                    <td>{{ $u->is_active ? 'Yes' : 'No' }}</td>
                    <td><a href="{{ route('superadmin.users.edit', $u) }}" class="text-[#0071e3] hover:underline text-sm">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection

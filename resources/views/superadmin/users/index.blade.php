@extends('layouts.app')

@section('title', __('navigation.users'))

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
                    <td class="hidden sm:table-cell text-muted">{{ $u->email }}</td>
                    <td>{{ $u->role?->label() }}</td>
                    <td>{{ $u->is_active ? 'Yes' : 'No' }}</td>
                    <td class="whitespace-nowrap">
                        <a href="{{ route('superadmin.users.edit', $u) }}" class="text-[#0071e3] hover:underline text-sm mr-3">Edit</a>
                        <form method="POST" action="{{ route('superadmin.users.destroy', $u) }}" class="inline"
                              onsubmit="return confirm('Delete {{ $u->name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection

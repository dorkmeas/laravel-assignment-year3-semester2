<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private ActivityLogService $activity)
    {
    }

    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->role, fn ($q) => $q->where('role', $request->role))
            ->when($request->q, fn ($q) => $q->where(function ($qq) use ($request) {
                $qq->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('email', 'like', '%'.$request->q.'%');
            }))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('superadmin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('superadmin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in(UserRole::values())],
            'preferred_language' => ['required', Rule::in(['km', 'en'])],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'preferred_language' => $data['preferred_language'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->activity->log('user.created', $request->user(), $user, $user->email);

        return redirect()->route('superadmin.users.index')
            ->with('success', __('users.messages.created'));
    }

    public function edit(User $user): View
    {
        return view('superadmin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in(UserRole::values())],
            'preferred_language' => ['required', Rule::in(['km', 'en'])],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if ($user->isSuperAdmin() && ($data['role'] !== UserRole::SuperAdmin->value || ! $request->boolean('is_active', true))) {
            $otherSuper = User::role(UserRole::SuperAdmin)->active()->where('id', '!=', $user->id)->exists();
            if (! $otherSuper) {
                return back()->withErrors(['role' => __('users.errors.last_super_admin')]);
            }
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];
        $user->preferred_language = $data['preferred_language'];
        $user->is_active = $request->boolean('is_active', true);

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        $this->activity->log('user.updated', $request->user(), $user);

        return redirect()->route('superadmin.users.index')
            ->with('success', __('users.messages.updated'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => __('users.errors.cannot_delete_self')]);
        }

        if ($user->isSuperAdmin()) {
            $otherSuper = User::role(UserRole::SuperAdmin)->active()->where('id', '!=', $user->id)->exists();
            if (! $otherSuper) {
                return back()->withErrors(['user' => __('users.errors.last_super_admin')]);
            }
        }

        $email = $user->email;
        $user->delete();

        $this->activity->log('user.deleted', $request->user(), null, $email);

        return redirect()->route('superadmin.users.index')
            ->with('success', __('users.messages.deleted'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        $users = User::orderBy('role')->orderBy('name')->paginate(15);
        $users->through(fn (User $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'role' => $u->role,
            'is_active' => (bool) $u->is_active,
        ]);

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'currentUserId' => auth()->id(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Users/Form', [
            'user' => null,
            'currentUserId' => auth()->id(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()],
            'role' => ['required', 'in:admin,operator'],
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active');

        $user = User::create($data);
        ActivityLogger::log('create', 'Pengguna', "Menambahkan pengguna baru: {$user->name} ({$user->role})", $user->id);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): Response
    {
        return Inertia::render('Admin/Users/Form', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_active' => (bool) $user->is_active,
            ],
            'currentUserId' => auth()->id(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', Password::min(8)->mixedCase()->numbers()],
            'role' => ['required', 'in:admin,operator'],
        ]);

        $isActive = $request->boolean('is_active');

        if ($user->id === auth()->id() && ($data['role'] !== $user->role || ! $isActive)) {
            return back()->withInput()->with('error', 'Anda tidak dapat mengubah role atau menonaktifkan akun yang sedang digunakan.');
        }

        if ($this->isLastActiveAdmin($user) && ($data['role'] !== 'admin' || ! $isActive)) {
            return back()->withInput()->with('error', 'Tidak dapat menurunkan role atau menonaktifkan satu-satunya admin yang aktif.');
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['is_active'] = $isActive;
        $user->update($data);

        ActivityLogger::log('update', 'Pengguna', "Memperbarui data pengguna: {$user->name} ({$user->role})", $user->id);

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($this->isLastActiveAdmin($user)) {
            return back()->with('error', 'Tidak dapat menghapus satu-satunya admin yang aktif.');
        }

        $name = $user->name;
        $id = $user->id;
        $user->delete();

        ActivityLogger::log('delete', 'Pengguna', "Menghapus pengguna: {$name}", $id);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    private function isLastActiveAdmin(User $user): bool
    {
        if ($user->role !== 'admin' || ! $user->is_active) {
            return false;
        }

        return User::where('role', 'admin')
            ->where('is_active', true)
            ->where('id', '!=', $user->id)
            ->count() === 0;
    }
}

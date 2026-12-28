<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->withCount(['wasteDeposits', 'redemptions', 'eventRegistrations'])
            ->withSum(['wasteDeposits as approved_weight' => function ($query): void {
                $query->where('status', 'approved');
            }], 'weight')
            ->orderByDesc('points')
            ->paginate(10);

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::create([...$request->validated(), 'points' => 0]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun baru berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $newRole = Role::from($validated['role']);

        if ($user->isAdmin() && $newRole !== Role::Admin && User::where('role', Role::Admin)->count() <= 1) {
            throw ValidationException::withMessages([
                'role' => 'Administrator terakhir tidak dapat diturunkan perannya.',
            ]);
        }

        $user->update($validated);

        if ($user->id === $request->user()->id && $newRole !== Role::Admin) {
            return redirect()->route('user.dashboard')
                ->with('success', 'Peran Anda berhasil diubah menjadi Pengguna.');
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Data akun '.$user->name.' berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user->isAdmin() && User::where('role', Role::Admin)->count() <= 1) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Administrator terakhir tidak dapat dihapus.');
        }

        if ($user->avatar) {
            Storage::disk('uploads')->delete($user->avatar);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun '.$user->name.' berhasil dihapus.');
    }
}

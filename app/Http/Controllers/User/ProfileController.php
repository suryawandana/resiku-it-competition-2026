<?php

namespace App\Http\Controllers\User;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('user.settings', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();
        unset($validated['avatar']);

        if (! $user->isAdmin()) {
            unset($validated['role']);
        } elseif (Role::from($validated['role']) !== Role::Admin && User::where('role', Role::Admin)->count() <= 1) {
            throw ValidationException::withMessages([
                'role' => 'Anda adalah satu-satunya administrator. Buat administrator lain terlebih dahulu sebelum mengubah peran Anda.',
            ]);
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('uploads')->delete($user->avatar);
            }

            $validated['avatar'] = $request->file('avatar')->store('avatars', 'uploads');
        }

        $user->update($validated);

        return redirect()->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin() && User::where('role', Role::Admin)->count() <= 1) {
            return redirect()->route('profile.edit')
                ->with('error', 'Anda adalah satu-satunya administrator. Buat administrator lain terlebih dahulu sebelum menghapus akun ini.');
        }

        if ($user->avatar) {
            Storage::disk('uploads')->delete($user->avatar);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $user->delete();

        return redirect()->route('home')
            ->with('success', 'Akun Anda telah dihapus. Terima kasih telah menggunakan Resiku.');
    }
}

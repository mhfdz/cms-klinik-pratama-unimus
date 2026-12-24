<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $this->ensureAdmin();

        return view('users.index', [
            'users' => User::query()
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        $this->ensureAdmin();

        return view('users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validated();

        $user = new User([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $user->forceFill([
            'email_verified_at' => now(),
        ])->save();

        return to_route('users.index')
            ->with('success', sprintf('Akun staf "%s" berhasil dibuat dan siap digunakan.', $user->name));
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->ensureAdmin();

        if ($user->id === 1 || $user->id === auth()->id()) {
            return back()->with('error', 'Akun admin utama atau akun yang sedang digunakan tidak dapat dihapus.');
        }

        $name = $user->name;
        $user->delete();

        return to_route('users.index')
            ->with('success', sprintf('Akun "%s" berhasil dihapus.', $name));
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }
}

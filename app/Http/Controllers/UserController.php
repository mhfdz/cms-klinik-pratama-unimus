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

        $actor = auth()->user();

        if ($user->isSuperAdmin() || $user->id === $actor?->id) {
            return back()->with('error', 'Akun admin utama atau akun yang sedang digunakan tidak dapat dihapus.');
        }

        if (! $actor?->isSuperAdmin() && $user->isBackupAdmin()) {
            return back()->with('error', 'Admin Backup tidak dapat menghapus sesama Admin Backup.');
        }

        if ($user->isBackupAdmin()) {
            $remaining = array_values(array_filter(
                User::backupAdminIds(),
                fn (int $id): bool => $id !== $user->id
            ));
            User::saveBackupAdminIds($remaining);
        }

        $name = $user->name;
        $user->delete();

        return to_route('users.index')
            ->with('success', sprintf('Akun "%s" berhasil dihapus.', $name));
    }

    public function toggleBackupAdmin(User $user): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Status Admin Utama tidak dapat diubah.');
        }

        $ids = User::backupAdminIds();

        if (in_array($user->id, $ids, true)) {
            $ids = array_values(array_filter($ids, fn (int $id): bool => $id !== $user->id));
            $message = sprintf('Akses Admin Backup untuk "%s" berhasil dicabut.', $user->name);
        } else {
            $ids[] = $user->id;
            $message = sprintf('"%s" berhasil ditunjuk sebagai Admin Backup.', $user->name);
        }

        User::saveBackupAdminIds($ids);

        return to_route('users.index')->with('success', $message);
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }
}

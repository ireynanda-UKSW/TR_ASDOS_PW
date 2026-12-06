<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller manajemen akun pengguna (Admin & Pelanggan) pada Panel Admin.
 */
class UserController extends Controller
{
    /**
     * Menampilkan seluruh akun terdaftar beserta jumlah pesanannya, dilengkapi pencarian nama/email
     * dan filter berdasarkan peran (admin atau pelanggan).
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $role = trim((string) $request->query('role', ''));

        $usersQuery = User::query()
            ->withCount('orders')
            ->latest();

        if ($search !== '') {
            $usersQuery->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (in_array($role, [User::ROLE_ADMIN, User::ROLE_PELANGGAN], true)) {
            $usersQuery->where('role', $role);
        }

        return view('admin.users.index', [
            'users' => $usersQuery->get(),
            'filters' => [
                'q' => $search,
                'role' => $role,
            ],
        ]);
    }

    /**
     * Menambahkan akun Admin atau Pelanggan baru langsung dari Panel Admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_PELANGGAN])],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Akun {$validated['name']} ({$validated['role']}) berhasil dibuat.");
    }

    /**
     * Mengubah peran pengguna antara "admin" dan "pelanggan" (dilengkapi pengaman agar admin
     * tidak dapat menurunkan peran akunnya sendiri).
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_PELANGGAN])],
        ]);

        $user->update(['role' => $validated['role']]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Peran {$user->name} diperbarui menjadi {$validated['role']}.");
    }

    /**
     * Menghapus akun pengguna dari tabel "users" (dilengkapi pengaman agar admin tidak menghapus
     * akun yang sedang aktif dipakai login).
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang aktif dipakai.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Akun {$name} telah dihapus.");
    }
}

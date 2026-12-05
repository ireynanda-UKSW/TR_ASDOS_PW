<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function __invoke(Request $request): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_admins' => User::where('role', User::ROLE_ADMIN)->count(),
            'total_pelanggan' => User::where('role', User::ROLE_PELANGGAN)->count(),
        ];

        $users = User::query()
            ->latest()
            ->select(['id', 'name', 'email', 'role', 'created_at'])
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'user' => $request->user(),
            'stats' => $stats,
            'users' => $users,
        ]);
    }
}

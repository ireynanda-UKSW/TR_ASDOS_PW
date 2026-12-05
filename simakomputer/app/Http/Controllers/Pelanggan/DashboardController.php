<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the pelanggan dashboard.
     */
    public function __invoke(Request $request): View
    {
        return view('pelanggan.dashboard', [
            'user' => $request->user(),
        ]);
    }
}

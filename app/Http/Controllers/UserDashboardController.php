<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('user.dashboard', [
            'applications' => Auth::user()
                ->applications()
                ->with('job')
                ->latest('applied_at')
                ->get(),
        ]);
    }
}

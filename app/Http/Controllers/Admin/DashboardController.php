<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        return view('admin.dashboard', [
            'jobCount' => Job::count(),
            'userCount' => User::count(),
            'applicationCount' => Application::count(),
            'latestJobs' => Job::latest()->take(5)->get(),
        ]);
    }
}

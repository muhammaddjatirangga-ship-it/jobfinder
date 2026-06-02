<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __invoke(): View
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        return view('admin.users', [
            'users' => User::withCount('applications')->latest()->paginate(12),
        ]);
    }
}

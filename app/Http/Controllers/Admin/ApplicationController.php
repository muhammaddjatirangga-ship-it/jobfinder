<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(): View
    {
        $this->authorizeAdmin();

        return view('admin.applications.index', [
            'applications' => Application::with(['job', 'user'])->latest('applied_at')->paginate(12),
        ]);
    }

    public function update(Request $request, Application $application): RedirectResponse
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'status' => ['required', 'in:pending,accepted,rejected'],
        ]);

        $application->update($data);

        return back()->with('status', 'Status lamaran berhasil diperbarui.');
    }

    public function download(Application $application)
    {
        $this->authorizeAdmin();

        abort_unless(Storage::exists($application->resume_file), 404);

        return Storage::download($application->resume_file);
    }

    private function authorizeAdmin(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
    }
}

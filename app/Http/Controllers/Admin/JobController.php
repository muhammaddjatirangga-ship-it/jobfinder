<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(): View
    {
        $this->authorizeAdmin();

        return view('admin.jobs.index', [
            'jobs' => Job::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('admin.jobs.form', [
            'job' => new Job(),
            'categories' => Job::CATEGORIES,
            'types' => Job::TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        Job::create($this->validatedData($request) + ['admin_id' => Auth::id()]);

        return redirect()->route('admin.jobs.index')->with('status', 'Lowongan berhasil ditambahkan.');
    }

    public function edit(Job $job): View
    {
        $this->authorizeAdmin();

        return view('admin.jobs.form', [
            'job' => $job,
            'categories' => Job::CATEGORIES,
            'types' => Job::TYPES,
        ]);
    }

    public function update(Request $request, Job $job): RedirectResponse
    {
        $this->authorizeAdmin();

        $job->update($this->validatedData($request));

        return redirect()->route('admin.jobs.index')->with('status', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Job $job): RedirectResponse
    {
        $this->authorizeAdmin();

        $job->delete();

        return back()->with('status', 'Lowongan berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:100'],
            'salary' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:'.implode(',', Job::TYPES)],
            'category' => ['required', 'in:'.implode(',', array_keys(Job::CATEGORIES))],
            'description' => ['required', 'string'],
        ]);
    }

    private function authorizeAdmin(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
    }
}

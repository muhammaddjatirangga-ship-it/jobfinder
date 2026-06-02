<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class JobController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'jobs' => Job::latest()->get(),
            'categories' => Job::CATEGORIES,
        ]);
    }

    public function index(Request $request): View
    {
        $jobs = Job::query()
            ->when($request->filled('kategori'), fn ($query) => $query->where('category', $request->kategori))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('jobs.index', [
            'jobs' => $jobs,
            'categories' => Job::CATEGORIES,
            'selectedCategory' => $request->kategori,
        ]);
    }

    public function show(Job $job): View
    {
        return view('jobs.show', [
            'job' => $job,
            'alreadyApplied' => Auth::check()
                ? Application::where('job_id', $job->id)->where('user_id', Auth::id())->exists()
                : false,
        ]);
    }

    public function apply(Request $request, Job $job): RedirectResponse
    {
        abort_unless(Auth::check(), 403);

        $data = $request->validate([
            'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:4096'],
        ]);

        $path = $data['resume']->store('resumes');

        Application::updateOrCreate(
            ['job_id' => $job->id, 'user_id' => Auth::id()],
            ['resume_file' => $path, 'status' => 'pending', 'applied_at' => now()]
        );

        return redirect()->route('user.dashboard')->with('status', 'Lamaran berhasil dikirim.');
    }
}

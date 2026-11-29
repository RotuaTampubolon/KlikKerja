<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobPostingController extends Controller
{
    /**
     * Menampilkan daftar lowongan milik employer yang sedang login.
     */
    public function index(Request $request): View
    {
        $jobPostings = JobPosting::query()
            ->where('user_id', $request->user()->id)
            ->with(['category', 'region'])
            ->latest()
            ->paginate(10);

        return view('job-postings.index', compact('jobPostings'));
    }
}
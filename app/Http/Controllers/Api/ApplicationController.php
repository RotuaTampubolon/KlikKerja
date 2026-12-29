<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\JobPosting;
use App\Services\ApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class ApplicationController extends Controller
{
    private const RELASI = ['job.category', 'job.region'];

    public function index(Request $request): AnonymousResourceCollection
    {
        return ApplicationResource::collection(
            Application::with(self::RELASI)
                ->where('seeker_profile_id', $request->user()->seekerProfile()->value('id'))
                ->latest()
                ->paginate(10)
        );
    }

    public function show(Application $application): ApplicationResource
    {
        Gate::authorize('view', $application);

        return new ApplicationResource($application->load(self::RELASI));
    }

    public function store(Request $request, JobPosting $job): JsonResponse
    {
        Gate::authorize('create', [Application::class, $job]);

        $application = ApplicationService::submit($request->user(), $job);
        abort_if($application === null, 409, 'Anda sudah melamar lowongan ini.');

        return (new ApplicationResource($application->load(self::RELASI)))
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('api.applications.show', $application));
    }
}

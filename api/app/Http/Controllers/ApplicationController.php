<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Http\Requests\QueryRequest;
use App\Http\Requests\StatusRequest;
use App\Models\Application;
use App\Models\Position;
use App\Services\ApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Resources\ApplicationResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ApplicationController extends Controller
{
    public function __construct(
        private readonly ApplicationService $applicationService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(QueryRequest $request, Position $position): AnonymousResourceCollection
    {
        $status = $request->validated('status');

        $applications = $this->applicationService
            ->getApplications(
                $position,
                $status ? ApplicationStatus::from($status) : null
            );

        return ApplicationResource::collection($applications);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Application $application)
    {
        //
    }

    /**
     * Update the status of the specified application.
     */
    public function updateStatus(
        StatusRequest $request,
        Application $application
    ): JsonResponse {

        $status = ApplicationStatus::from(
            $request->validated('status')
        );
        $result = $this->applicationService->updateStatus(
            $application,
            $status
        );

        if (! $result['success']) {
            return response()->json([
                'message' => "This application is already {$result['application']->status->value}.",
                'data' => new ApplicationResource($result['application']),
            ], 409);
        }

        return response()->json([
            'data' => new ApplicationResource($result['application']),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application)
    {
        //
    }
}

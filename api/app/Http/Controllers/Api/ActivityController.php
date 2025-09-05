<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityController extends BaseApiController
{
    /**
     * Get all active activities
     */
    public function index(Request $request): JsonResponse
    {
        // TODO: Implement get activities logic
        return $this->sendResponse([], 'Get activities functionality to be implemented');
    }

    /**
     * Get specific activity details
     */
    public function show(int $id): JsonResponse
    {
        // TODO: Implement get activity details logic
        return $this->sendResponse([], 'Get activity details functionality to be implemented');
    }

    /**
     * Get activity current round info
     */
    public function currentRound(int $activityId): JsonResponse
    {
        // TODO: Implement get current round logic
        return $this->sendResponse([], 'Get current round functionality to be implemented');
    }

    /**
     * Join activity (create order)
     */
    public function join(Request $request, int $activityId): JsonResponse
    {
        // TODO: Implement join activity logic
        return $this->sendResponse([], 'Join activity functionality to be implemented');
    }
}
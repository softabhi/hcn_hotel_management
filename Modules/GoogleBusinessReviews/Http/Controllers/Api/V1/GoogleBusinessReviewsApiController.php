<?php

namespace Modules\GoogleBusinessReviews\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ModuleManagerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\GoogleBusinessReviews\Services\GoogleBusinessReviewService;

class GoogleBusinessReviewsApiController extends Controller
{
    public function __construct(
        private readonly ModuleManagerService $modules,
        private readonly GoogleBusinessReviewService $gmb,
    ) {}

    public function googleReviews(Request $request): JsonResponse
    {
        if (! $this->modules->isActive(ModuleManagerService::MODULE_GOOGLE_REVIEWS)) {
            return response()->json([
                'success' => false,
                'message' => 'Google Business Reviews module is not installed or currently disabled.',
            ], 403);
        }

        $showcase = $this->gmb->publicShowcaseData(
            null,
            $request->integer('property_id') ?: null,
            max(1, min(30, $request->integer('limit', 12)))
        );

        return response()->json([
            'success' => true,
            'message' => 'Verified Google Business reviews loaded.',
            'data' => $showcase,
        ]);
    }
}

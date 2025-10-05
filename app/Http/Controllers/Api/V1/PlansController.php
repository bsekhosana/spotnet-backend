<?php

namespace App\Http\Controllers\API\V1;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\PlanResource;
use App\Models\Plan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlansController extends Controller
{
    /**
     * Get available plans for operator
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $operator = $request->user();

            // Base query for active plans
            $query = Plan::where('active', true);

            // Filter by operator's circle scope
            if ($operator && $operator->circle) {
                $circleName = $operator->circle->name;

                // Plans available to this circle
                $query->where(function ($q) use ($circleName) {
                    $q->where('scope', 'GLOBAL')
                      ->orWhere('scope', $circleName);
                });
            } else {
                // For unauthenticated requests, only show GLOBAL plans
                $query->where('scope', 'GLOBAL');
            }

            $plans = $query->orderBy('price_cents')->get();

            // Apply operator-specific overrides if premium
            if ($operator && $operator->premium) {
                $plans = $plans->map(function ($plan) use ($operator) {
                    $override = $operator->planOverrides()
                        ->where('plan_id', $plan->id)
                        ->where('active', true)
                        ->first();

                    if ($override && $override->markup_percent) {
                        $plan->price_cents = $plan->price_cents * (1 + $override->markup_percent / 100);
                        $plan->override_markup = $override->markup_percent;
                    }

                    return $plan;
                });
            }

            return ResponseHelper::success([
                'plans' => PlanResource::collection($plans),
                'operator_premium' => $operator ? $operator->premium : false,
            ], 'Plans retrieved successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to retrieve plans: ' . $e->getMessage(), 500);
        }
    }
}

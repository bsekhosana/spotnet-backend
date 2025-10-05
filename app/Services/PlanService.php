<?php

namespace App\Services;

use App\Models\Operator;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Collection;

class PlanService
{
    /**
     * Get available plans for operator
     */
    public function getPlansForOperator(?Operator $operator = null): Collection
    {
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
            $plans = $this->applyOperatorOverrides($plans, $operator);
        }

        return $plans;
    }

    /**
     * Apply operator plan overrides for premium operators
     */
    private function applyOperatorOverrides(Collection $plans, Operator $operator): Collection
    {
        return $plans->map(function ($plan) use ($operator) {
            $override = $operator->planOverrides()
                ->where('plan_id', $plan->id)
                ->where('active', true)
                ->first();

            if ($override && $override->markup_percent) {
                $plan->price_cents = $plan->price_cents * (1 + $override->markup_percent / 100);
                $plan->override_markup = $override->markup_percent;
                $plan->original_price_cents = $plan->price_cents / (1 + $override->markup_percent / 100);
            }

            return $plan;
        });
    }

    /**
     * Get plan by ID with operator context
     */
    public function getPlanForOperator(string $planId, ?Operator $operator = null): ?Plan
    {
        $plan = Plan::where('id', $planId)
            ->where('active', true)
            ->first();

        if (!$plan) {
            return null;
        }

        // Check if plan is available to operator's circle
        if ($operator && $operator->circle) {
            $circleName = $operator->circle->name;

            if ($plan->scope !== 'GLOBAL' && $plan->scope !== $circleName) {
                return null;
            }
        } elseif ($plan->scope !== 'GLOBAL') {
            return null;
        }

        // Apply operator overrides if premium
        if ($operator && $operator->premium) {
            $override = $operator->planOverrides()
                ->where('plan_id', $plan->id)
                ->where('active', true)
                ->first();

            if ($override && $override->markup_percent) {
                $plan->price_cents = $plan->price_cents * (1 + $override->markup_percent / 100);
                $plan->override_markup = $override->markup_percent;
            }
        }

        return $plan;
    }

    /**
     * Check if operator can access plan
     */
    public function canOperatorAccessPlan(Plan $plan, Operator $operator): bool
    {
        if ($plan->scope === 'GLOBAL') {
            return true;
        }

        if ($operator->circle && $plan->scope === $operator->circle->name) {
            return true;
        }

        return false;
    }

    /**
     * Get plan pricing for operator
     */
    public function getPlanPricing(Plan $plan, Operator $operator): array
    {
        $basePrice = $plan->price_cents;
        $finalPrice = $basePrice;
        $markup = 0;

        if ($operator->premium) {
            $override = $operator->planOverrides()
                ->where('plan_id', $plan->id)
                ->where('active', true)
                ->first();

            if ($override && $override->markup_percent) {
                $markup = $override->markup_percent;
                $finalPrice = $basePrice * (1 + $markup / 100);
            }
        }

        return [
            'base_price_cents' => $basePrice,
            'final_price_cents' => $finalPrice,
            'markup_percent' => $markup,
            'base_price_formatted' => '$' . number_format($basePrice / 100, 2),
            'final_price_formatted' => '$' . number_format($finalPrice / 100, 2),
        ];
    }
}

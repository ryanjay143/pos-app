<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Http\Requests\StoreSubscriptionPlanRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SubscriptionPlanController extends Controller
{
    // GET: List all plans
    public function index(): JsonResponse
    {
        $plans = SubscriptionPlan::all();
        
        return response()->json([
            'plans' => $plans
        ]);
    }

    // POST: Create a new plan
    public function store(StoreSubscriptionPlanRequest $request): JsonResponse
    {
        // Validated data comes from the Request file
        $plan = SubscriptionPlan::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Subscription Plan created successfully',
            'plans' => $plan
        ], 201);
    }

    // GET: Show specific plan
    public function show($id): JsonResponse
    {
        $plan = SubscriptionPlan::find($id);

        if (!$plan) {
            return response()->json(['success' => false, 'message' => 'Plan not found'], 404);
        }

        return response()->json([
            'success' => true,
            'plan' => $plan
        ]);
    }

    // PUT/PATCH: Update a plan
    public function update(StoreSubscriptionPlanRequest $request, $id): JsonResponse
    {
        $plan = SubscriptionPlan::find($id);

        if (!$plan) {
            return response()->json(['success' => false, 'message' => 'Plan not found'], 404);
        }

        $plan->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Subscription Plan updated successfully',
            'plan' => $plan
        ]);
    }

    // DELETE: Remove a plan
    public function destroy($id): JsonResponse
    {
        $plan = SubscriptionPlan::find($id);

        if (!$plan) {
            return response()->json(['success' => false, 'message' => 'Plan not found'], 404);
        }

        $plan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Subscription Plan deleted successfully'
        ]);
    }

    // PATCH: Custom function to toggle Status
    public function toggleStatus($id): JsonResponse
    {
        $plan = SubscriptionPlan::find($id);

        if (!$plan) {
            return response()->json(['success' => false, 'message' => 'Plan not found'], 404);
        }

        // Toggle between 0 (active) and 1 (inactive)
        $plan->status = $plan->status === 0 ? 1 : 0;
        $plan->save();

        $statusText = $plan->status === 0 ? 'Active' : 'Inactive';

        return response()->json([
            'success' => true,
            'message' => "Plan status changed to {$statusText}",
            'plan' => $plan
        ]);
    }
}
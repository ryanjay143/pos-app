<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StoreController extends Controller
{
    public function index()
    {
        // Fetch stores ordered by newest first
        // 'with('plan')' eager loads the relationship to avoid N+1 query performance issues
        $stores = Store::with('plan')->latest()->get();

        return response()->json([
            'success' => true,
            'stores' => $stores
        ]);
    }
    public function store(Request $request)
    {
        // 1. Validate Request
        // Note: If this fails, Laravel automatically stops here and sends a 422 error.
        // It will NOT go to the try/catch block.
        $validated = $request->validate([
            'store_name'    => 'required|string|max:255',
            'store_code'    => 'nullable|string|max:50|unique:stores,store_code',
            'city'          => 'required|string|max:100',
            'full_address'  => 'required|string|max:500',
            'barangay'      => 'required|string|max:100',
            'contact_number'=> 'required|string|max:20',
            'email'         => 'required|email|max:255|unique:stores,email',
            'owner_name'    => 'required|string|max:255',
            'manager_name'  => 'nullable|string|max:255',
            'owner_contact' => 'required|string|max:20',
            'plan_id'       => 'nullable|exists:subscription_plans,id',
        ]);

        DB::beginTransaction();

        try {
            // 2. Create Store
            $store = Store::create([
                // Use '?? null' to prevent "Undefined Index" error if plan_id is missing
                'subscription_plan_id' => $validated['plan_id'] ?? null, 
                
                'store_name'     => $validated['store_name'],
                'store_code'     => $validated['store_code'] ?? null,
                'city'           => $validated['city'],
                'full_address'   => $validated['full_address'],
                'barangay'       => $validated['barangay'],
                'contact_number' => $validated['contact_number'],
                'email'          => $validated['email'],
                'owner_name'     => $validated['owner_name'],
                'manager_name'   => $validated['manager_name'] ?? null,
                'owner_contact'  => $validated['owner_contact'],
                
                // Ensure this matches your database column type (String vs Integer)
                // If your migration is string, use 'Active'. If integer/boolean, use 1.
                'status'         => 'Active', 
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Store created successfully',
                'store'   => $store
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // This message returns to frontend as Error 500
            return response()->json([
                'success' => false,
                'message' => 'System Error: ' . $e->getMessage()
            ], 500);
        }
    }
}

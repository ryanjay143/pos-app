<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Allow all users (add auth logic if needed)
    }

    public function rules(): array
    {
        return [
            'plan_name' => 'required|string|max:255',
            'price'     => 'required|numeric|min:0',
            'cycle'     => 'required|string|max:50', // e.g., Monthly, Yearly
            'features'  => 'required|array', // Expecting an array ["Feature 1", "Feature 2"]
            'features.*'=> 'string',
            'status'    => 'boolean', // Optional, defaults to 0 (active) in DB
        ];
    }
}
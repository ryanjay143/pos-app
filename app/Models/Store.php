<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
   use HasFactory;

    protected $fillable = [
        'subscription_plan_id',
        'store_name',
        'store_code',
        'city',
        'full_address',
        'barangay',
        'contact_number',
        'email',
        'owner_name',
        'manager_name',
        'owner_contact',
        'status',
    ];

    // Relationship: A Store belongs to a Subscription Plan
    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }
}

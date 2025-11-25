<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $table = 'subscription_plans';

    protected $fillable = [
        'plan_name',
        'price',
        'cycle',
        'features',
        'status',
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
        'status' => 'integer',
    ];

    // Helper to check if active based on your migration comment
    // 0 = active, 1 = inactive
    public function isActive(): bool
    {
        return $this->status === 0;
    }

}

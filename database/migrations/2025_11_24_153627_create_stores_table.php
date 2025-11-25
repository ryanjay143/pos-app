<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_plan_id')
                  ->nullable()
                  ->constrained('subscription_plans')
                  ->nullOnDelete(); 
            $table->string('store_name');
            $table->string('store_code')->nullable()->unique(); 
            $table->string('city');
            $table->text('full_address');
            $table->string('barangay');
            $table->string('contact_number');
            $table->string('email')->unique(); 
            $table->string('owner_name');
            $table->string('manager_name')->nullable();
            $table->string('owner_contact');
            $table->string('status')->default(0)->comment("0 = 'active', 1 = 'inactive'"); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};

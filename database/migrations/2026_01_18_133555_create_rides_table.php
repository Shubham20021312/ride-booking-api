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
        Schema::create('rides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('passenger_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('driver_id')->nullable()->constrained('users')->onDelete('set null');
            $table->decimal('pickup_latitude', 10, 8);
            $table->decimal('pickup_longitude', 11, 8);
            $table->decimal('destination_latitude', 10, 8);
            $table->decimal('destination_longitude', 11, 8);
            $table->enum('status', [
                'pending',
                'requested',
                'in_progress',
                'passenger_completed',
                'driver_completed',
                'completed'
            ])->default('pending');
            $table->timestamp('passenger_completed_at')->nullable();
            $table->timestamp('driver_completed_at')->nullable();
            $table->timestamps();
            
            $table->index(['status']);
            $table->index(['passenger_id']);
            $table->index(['driver_id']);
            $table->index(['pickup_latitude', 'pickup_longitude']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rides');
    }
};

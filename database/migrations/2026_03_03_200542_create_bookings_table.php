<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 20)->unique();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('vehicle_id')->constrained();
            $table->foreignId('driver_id')->constrained();
            $table->foreignId('approver1_id')->constrained('users');
            $table->foreignId('approver2_id')->constrained('users');
            $table->foreignId('region_id')->constrained();
            $table->string('destination');
            $table->text('purpose');
            $table->dateTime('departure_datetime');
            $table->dateTime('return_datetime');
            $table->unsignedSmallInteger('passenger_count')->default(1);
            $table->enum('status', [
                'waiting_approval_1',
                'waiting_approval_2',
                'approved',
                'rejected',
                'in_progress',
                'completed',
                'cancelled',
            ])->default('waiting_approval_1');
            $table->text('approver1_notes')->nullable();
            $table->text('approver2_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved1_at')->nullable();
            $table->timestamp('approved2_at')->nullable();
            /* Realisasi */
            $table->decimal('start_km', 10, 1)->nullable();
            $table->decimal('end_km', 10, 1)->nullable();
            $table->decimal('fuel_used', 8, 2)->nullable()->comment('liter');
            $table->decimal('fuel_cost', 14, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('bookings'); }
};
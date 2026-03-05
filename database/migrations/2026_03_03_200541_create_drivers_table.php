<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('license_number', 30)->unique();
            $table->enum('license_type', ['A', 'B1', 'B2', 'C']);
            $table->date('license_expiry');
            $table->string('phone', 20);
            $table->string('address')->nullable();
            $table->foreignId('region_id')->constrained();
            $table->enum('status', ['available', 'on_duty', 'off', 'inactive'])->default('available');
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('drivers'); }
};
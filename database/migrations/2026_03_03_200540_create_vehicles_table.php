<?php



use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('license_plate', 20)->unique();
            $table->string('brand', 60);
            $table->string('model', 60);
            $table->unsignedSmallInteger('year');
            $table->enum('type', ['passenger', 'cargo']);
            $table->enum('ownership', ['company', 'rental']);
            $table->foreignId('region_id')->constrained();
            $table->unsignedSmallInteger('capacity');
            $table->enum('fuel_type', ['solar', 'pertalite', 'pertamax', 'premium'])->default('solar');
            $table->decimal('current_km', 10, 1)->default(0);
            $table->date('last_service_date')->nullable();
            $table->decimal('last_service_km', 10, 1)->nullable();
            $table->unsignedInteger('service_interval_km')->default(5000)->comment('km interval service');
            $table->enum('status', ['available', 'in_use', 'maintenance', 'inactive'])->default('available');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('vehicles'); }
};
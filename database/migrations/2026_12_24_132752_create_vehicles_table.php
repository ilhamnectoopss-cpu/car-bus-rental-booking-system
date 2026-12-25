<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('service_categories')
                ->nullOnDelete();
            $table->enum('type', ['car', 'bus']);
            $table->string('name');
            $table->string('plate_number')->unique();
            $table->unsignedInteger('capacity');
            $table->decimal('price_per_day', 12, 2)->default(0);
            $table->text('facilities')->nullable();
            $table->string('photo_path')->nullable();
            $table->enum('status', ['available', 'maintenance', 'unavailable'])->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};

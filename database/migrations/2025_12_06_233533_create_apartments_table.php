<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('apartments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('governorate'); // المحافظة
            $table->string('city');
            $table->decimal('area', 8, 2);
            $table->string('image')->nullable();
            $table->decimal('monthly_rent', 10, 2);
            $table->date('available_from')->nullable(); // بداية التوفر
            $table->date('available_to')->nullable();
            $table->enum('status', ['available', 'rented', 'pending'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartments');
    }
};

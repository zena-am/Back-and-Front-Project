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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // ربط التقييم بالشقة
            $table->foreignId('apartment_id')
                ->constrained('apartments')
                ->cascadeOnDelete();

            // ربط التقييم بالمستأجر
            $table->foreignId('tenant_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // ربط التقييم بالحجز (تقييم واحد لكل حجز)
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete()
                ->unique();

            // التقييم الرقمي (1-5)
            $table->unsignedTinyInteger('rating');

            // نص التقييم (اختياري)
            $table->text('comment')->nullable();

            // حالة التقييم
            $table->enum('status', ['pending', 'published', 'rejected'])
                ->default('published');

            $table->timestamps();
            $table->softDeletes(); // للحذف الناعم
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};

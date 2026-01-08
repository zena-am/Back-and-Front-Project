<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('apartment_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apartment_id')->constrained('apartments')->cascadeOnDelete();
            $table->date('start_date');   // بداية الفترة الأصلية
            $table->date('end_date');     // نهاية الفترة الأصلية
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apartment_availabilities');
    }
};

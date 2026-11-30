<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professional_day_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->constrained('professionals')->cascadeOnDelete();
            $table->date('date');
            $table->boolean('is_available')->default(true);
            $table->json('available_hours')->nullable();
            $table->string('note', 200)->nullable();
            $table->timestamps();

            $table->unique(['professional_id', 'date'], 'prof_day_avail_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('professional_day_availabilities');
    }
};

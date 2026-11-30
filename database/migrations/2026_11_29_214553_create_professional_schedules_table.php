<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professional_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->constrained('professionals')->cascadeOnDelete();
            // Día de la semana: 0=Domingo, 1=Lunes ... 6=Sábado
            $table->tinyInteger('day_of_week'); // 0-6
            $table->time('start_time');         // ej: 09:00
            $table->time('end_time');           // ej: 18:00
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['professional_id', 'day_of_week'], 'prof_day_unique');
        });

        // Tabla para bloquear días específicos (vacaciones, feriados, etc.)
        Schema::create('professional_blocked_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->constrained('professionals')->cascadeOnDelete();
            $table->date('blocked_date');
            $table->string('reason')->nullable(); // ej: "Feriado", "Vacaciones", "Ocupado"
            $table->timestamps();

            $table->unique(['professional_id', 'blocked_date'], 'prof_blocked_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('professional_blocked_dates');
        Schema::dropIfExists('professional_schedules');
    }
};

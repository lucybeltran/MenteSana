<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('availability_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->constrained()->cascadeOnDelete();
            $table->tinyInteger('day_of_week')->comment('0=Domingo, 1=Lunes, ..., 6=Sábado');
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['professional_id', 'day_of_week']);
        });

        Schema::create('availability_exceptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('professional_id')->constrained()->cascadeOnDelete();
            $table->datetime('slot_start');
            $table->datetime('slot_end');
            $table->enum('modality', ['presential', 'virtual']);
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
            $table->string('room_link')->nullable()->comment('Enlace Jitsi Meet');
            $table->string('anonymous_alias')->nullable()->comment('Alias si reserva anónimamente');
            $table->text('notes_patient')->nullable()->comment('Motivo/notas del paciente');
            $table->text('cancel_reason')->nullable();
            $table->foreignId('city_id')->constrained('cities');
            $table->timestamps();

            $table->index(['patient_id', 'status']);
            $table->index(['professional_id', 'status']);
            $table->index('slot_start');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('availability_exceptions');
        Schema::dropIfExists('availability_slots');
    }
};

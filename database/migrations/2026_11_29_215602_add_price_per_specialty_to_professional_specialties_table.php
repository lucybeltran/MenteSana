<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Agregar precio personalizado por especialidad en la tabla pivote
        Schema::table('professional_specialties', function (Blueprint $table) {
            // Precio específico para esa especialidad (null = usa el precio general del profesional)
            $table->unsignedSmallInteger('custom_price')->nullable()->after('specialty_id')
                  ->comment('Precio específico para esta especialidad en BOB. Null = usa price_from del profesional.');
            $table->string('session_duration', 20)->default('50 min')->after('custom_price')
                  ->comment('Duración de la sesión para esta especialidad');
        });

        // Agregar campo "approach" / especialidad destacada en professionals si no existe
        Schema::table('professionals', function (Blueprint $table) {
            if (!Schema::hasColumn('professionals', 'license_number')) {
                $table->string('license_number')->nullable()->after('years_experience');
            }
        });
    }

    public function down(): void
    {
        Schema::table('professional_specialties', function (Blueprint $table) {
            $table->dropColumn(['custom_price', 'session_duration']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Agregar campos de recordatorio y visibilidad a appointments
        Schema::table('appointments', function (Blueprint $table) {
            $table->boolean('reminder_sent')->default(false)->after('cancel_reason');
            $table->timestamp('reminder_at')->nullable()->after('reminder_sent');
            $table->boolean('patient_deleted')->default(false)->after('reminder_at');
            $table->boolean('professional_deleted')->default(false)->after('patient_deleted');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['reminder_sent', 'reminder_at', 'patient_deleted', 'professional_deleted']);
        });
    }
};

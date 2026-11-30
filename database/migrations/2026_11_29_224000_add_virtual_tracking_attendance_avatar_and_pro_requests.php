<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('professionals', function (Blueprint $table) {
            if (!Schema::hasColumn('professionals', 'avatar')) {
                $table->string('avatar')->nullable()->after('full_name');
            }
            if (!Schema::hasColumn('professionals', 'featured_request_status')) {
                $table->string('featured_request_status', 30)->default('none')->after('is_featured');
                $table->timestamp('featured_requested_at')->nullable()->after('featured_request_status');
                $table->string('featured_payment_ref', 150)->nullable()->after('featured_requested_at');
                $table->string('featured_request_note', 255)->nullable()->after('featured_payment_ref');
            }
        });

        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'session_started_at')) {
                $table->timestamp('session_started_at')->nullable()->after('room_link');
                $table->unsignedSmallInteger('virtual_minutes')->default(0)->after('session_started_at');
                $table->boolean('professional_confirmed_attendance')->default(false)->after('virtual_minutes');
                $table->boolean('patient_confirmed_attendance')->default(false)->after('professional_confirmed_attendance');
            }
        });

        if (!Schema::hasTable('admin_notifications')) {
            Schema::create('admin_notifications', function (Blueprint $table) {
                $table->id();
                $table->string('type', 40);
                $table->string('title');
                $table->text('message');
                $table->foreignId('professional_id')->nullable()->constrained('professionals')->nullOnDelete();
                $table->string('action_tab', 40)->default('resumen');
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_notifications');

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn([
                'session_started_at',
                'virtual_minutes',
                'professional_confirmed_attendance',
                'patient_confirmed_attendance',
            ]);
        });

        Schema::table('professionals', function (Blueprint $table) {
            $table->dropColumn([
                'avatar',
                'featured_request_status',
                'featured_requested_at',
                'featured_payment_ref',
                'featured_request_note',
            ]);
        });
    }
};

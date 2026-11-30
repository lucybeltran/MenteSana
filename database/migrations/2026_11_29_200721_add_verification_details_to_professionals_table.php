<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('professionals', function (Blueprint $table) {
            $table->string('license_number')->nullable()->after('years_experience')->comment('Matrícula o Registro Profesional');
            $table->string('university')->nullable()->after('license_number')->comment('Universidad de titulación');
            $table->boolean('national_id_verified')->default(false)->after('verification_status');
            $table->boolean('diploma_verified')->default(false)->after('national_id_verified');
            $table->boolean('registry_verified')->default(false)->after('diploma_verified');
            $table->timestamp('verified_at')->nullable()->after('registry_verified');
        });
    }

    public function down(): void
    {
        Schema::table('professionals', function (Blueprint $table) {
            $table->dropColumn([
                'license_number',
                'university',
                'national_id_verified',
                'diploma_verified',
                'registry_verified',
                'verified_at',
            ]);
        });
    }
};

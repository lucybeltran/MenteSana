<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professionals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('full_name');
            $table->text('bio')->nullable();
            $table->text('approach')->nullable()->comment('Enfoque terapéutico');
            $table->unsignedTinyInteger('years_experience')->default(0);
            $table->unsignedSmallInteger('price_from')->default(0)->comment('Precio mínimo en BOB');
            $table->unsignedSmallInteger('price_to')->nullable()->comment('Precio máximo en BOB');
            $table->string('currency', 3)->default('BOB');
            $table->enum('modality', ['presential', 'virtual', 'both'])->default('both');
            $table->foreignId('city_id')->constrained('cities');
            $table->string('zone')->nullable()->comment('Zona de Potosí, NO dirección exacta');
            $table->enum('gender', ['male', 'female', 'other', 'prefer_not_to_say'])->nullable();
            $table->json('languages')->nullable()->comment('Idiomas que habla');
            $table->enum('verification_status', ['pending_review', 'approved', 'rejected'])->default('pending_review');
            $table->text('rejection_reason')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamp('featured_until')->nullable();
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->unsignedInteger('review_count')->default(0);
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->index(['verification_status', 'is_active']);
            $table->index('slug');
        });

        Schema::create('professional_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->constrained()->cascadeOnDelete();
            $table->enum('doc_type', ['title', 'professional_registry', 'national_id']);
            $table->string('file_path');
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('professional_specialties', function (Blueprint $table) {
            $table->foreignId('professional_id')->constrained()->cascadeOnDelete();
            $table->foreignId('specialty_id')->constrained()->cascadeOnDelete();
            $table->primary(['professional_id', 'specialty_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('professional_specialties');
        Schema::dropIfExists('professional_documents');
        Schema::dropIfExists('professionals');
    }
};

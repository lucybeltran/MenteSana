<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('professionals', function (Blueprint $table) {
            $table->unsignedInteger('completed_appointments_count')->default(0)->after('review_count');
            $table->string('featured_plan')->nullable()->default(null)->after('is_featured')->comment('basic_pro, premium_pro');
            $table->decimal('monthly_subscription_fee', 6, 2)->default(39.00)->after('featured_plan');
            $table->timestamp('subscription_renews_at')->nullable()->after('featured_until');
        });
    }

    public function down(): void
    {
        Schema::table('professionals', function (Blueprint $table) {
            $table->dropColumn([
                'completed_appointments_count',
                'featured_plan',
                'monthly_subscription_fee',
                'subscription_renews_at',
            ]);
        });
    }
};

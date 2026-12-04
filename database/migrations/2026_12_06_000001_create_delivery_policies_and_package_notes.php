<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Additive only.
 * - packages: vegetable quality note and an internal (admin-only) note.
 * - delivery_policies (+ pivot to packages): structured shipping rules managed from the admin panel.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->string('vegetable_note', 200)->nullable()->after('vegetable_info');
            $table->text('admin_note')->nullable()->after('additional_info');
        });

        Schema::create('delivery_policies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->json('purchase_types')->nullable();
            $table->json('meal_options')->nullable();
            $table->string('distance_condition', 10)->nullable();
            $table->decimal('distance_km', 5, 1)->nullable();
            $table->string('fee_type', 12)->default('free');
            $table->unsignedInteger('fee_amount')->nullable();
            $table->string('fee_unit', 30)->nullable();
            $table->unsignedSmallInteger('min_packages')->nullable();
            $table->boolean('is_confirmed')->default(false);
            $table->text('admin_note')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('delivery_policy_package', function (Blueprint $table) {
            $table->foreignId('delivery_policy_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->primary(['delivery_policy_id', 'package_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_policy_package');
        Schema::dropIfExists('delivery_policies');
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn(['vegetable_note', 'admin_note']);
        });
    }
};

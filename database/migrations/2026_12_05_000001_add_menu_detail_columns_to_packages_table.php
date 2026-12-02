<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Additive only: structured package details (protein, vegetables, carbs, fruit, delivery).
 * Existing columns and data are left untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->text('protein_options')->nullable()->after('portion');
            $table->string('vegetable_info', 200)->nullable()->after('protein_options');
            $table->string('carb_info', 200)->nullable()->after('vegetable_info');
            $table->string('fruit_info', 200)->nullable()->after('carb_info');
            $table->text('delivery_info')->nullable()->after('fruit_info');
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn(['protein_options', 'vegetable_info', 'carb_info', 'fruit_info', 'delivery_info']);
        });
    }
};

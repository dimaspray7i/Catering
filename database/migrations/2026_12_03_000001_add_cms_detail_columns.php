<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Additive only: new nullable/defaulted columns, no existing data is changed.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->text('nutrition_info')->nullable()->after('portion');
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->text('ingredients')->nullable()->after('description');
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('image');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->date('issued_at')->nullable()->after('year');
        });
    }

    public function down(): void
    {
        Schema::table('certificates', fn (Blueprint $table) => $table->dropColumn('issued_at'));
        Schema::table('galleries', fn (Blueprint $table) => $table->dropColumn('is_featured'));
        Schema::table('menus', fn (Blueprint $table) => $table->dropColumn('ingredients'));
        Schema::table('packages', fn (Blueprint $table) => $table->dropColumn('nutrition_info'));
    }
};

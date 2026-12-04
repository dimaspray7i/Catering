<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Internal note on menus (not shown on the website), e.g. "name taken from the photo, details still needed from the owner".
 * Adds one nullable column; existing data is untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->text('admin_note')->nullable()->after('nutrition_notes');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn('admin_note');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('tagline', 200)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('price')->nullable();
            $table->string('price_unit', 50)->nullable();
            $table->string('image')->nullable();
            $table->string('duration', 100)->nullable();
            $table->string('portion', 100)->nullable();
            $table->text('advantages')->nullable();
            $table->text('additional_info')->nullable();
            $table->boolean('is_highlighted')->default(false);
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_published', 'sort_order']);
        });

        Schema::create('package_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('content', 255);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('menu_package', function (Blueprint $table) {
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_id')->constrained()->cascadeOnDelete();
            $table->primary(['package_id', 'menu_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_package');
        Schema::dropIfExists('package_items');
        Schema::dropIfExists('packages');
    }
};

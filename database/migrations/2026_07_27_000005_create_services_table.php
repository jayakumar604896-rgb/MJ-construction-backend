<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category')->nullable();
            $table->text('short_desc')->nullable();
            $table->longText('full_desc')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('image')->nullable();
            $table->json('features')->nullable();
            $table->json('specifications')->nullable();
            $table->json('deliverables')->nullable();
            $table->string('est_timeline')->nullable();
            $table->string('cost_per_sqft_range')->nullable();
            $table->json('faqs')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

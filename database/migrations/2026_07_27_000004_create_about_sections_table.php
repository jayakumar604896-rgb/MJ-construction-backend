<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('About MJ Construction');
            $table->string('subtitle')->nullable();
            $table->text('main_description')->nullable();
            $table->text('secondary_description')->nullable();
            $table->integer('years_experience')->default(15);
            $table->integer('completed_projects')->default(250);
            $table->integer('happy_clients')->default(300);
            $table->integer('expert_workers')->default(80);
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();
            $table->string('image_1')->nullable();
            $table->string('image_2')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_sections');
    }
};

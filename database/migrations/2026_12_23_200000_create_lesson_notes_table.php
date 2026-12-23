<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_notes', function (Blueprint $table) {
            $table->id();
            $table->string('course');
            $table->unsignedSmallInteger('module_id');
            $table->string('lesson_slug');
            $table->text('body')->nullable();
            $table->boolean('bookmarked')->default(false);
            $table->timestamps();
            $table->unique(['course', 'module_id', 'lesson_slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_notes');
    }
};

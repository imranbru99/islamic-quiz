<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deen_cards', function (Blueprint $table) {
            $table->id();
            $table->string('question_text');
            $table->string('topic');
            $table->string('answer_line');
            $table->string('age_band');
            $table->unsignedInteger('points')->default(0);
            $table->boolean('checked')->default(false);
            $table->text('explanation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deen_cards');
    }
};

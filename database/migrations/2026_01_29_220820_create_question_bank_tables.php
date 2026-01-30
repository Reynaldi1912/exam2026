<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('question_banks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('bank_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_bank_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['multiple_choice', 'essay', 'true_false', 'matching', 'short_essay', 'complex_multiple_choice']);
            $table->longText('content');
            $table->float('score')->default(0);
            $table->timestamps();
        });

        Schema::create('bank_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_question_id')->constrained()->onDelete('cascade');
            $table->text('content');
            $table->boolean('is_correct')->default(false);
            $table->string('matching_pair')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_options');
        Schema::dropIfExists('bank_questions');
        Schema::dropIfExists('question_banks');
    }
};

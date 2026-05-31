<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('flashcards', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->foreignUuid('flashcard_set_id')
                ->constrained('flashcard_sets');
            $table->string('front');
            $table->text('back');
            $table->string('front_language_code', 10);
            $table->string('back_language_code', 10);
            $table->timestamps();

            $table->index(['user_id', 'flashcard_set_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flashcards');
    }
};

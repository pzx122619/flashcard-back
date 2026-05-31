<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('flashcard_sets', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->foreignUuid('folder_id')
                ->constrained('folders')
                ->cascadeOnDelete();
            $table->string('name');
            $table->string('front_language_code', 10);
            $table->string('back_language_code', 10);
            $table->timestamps();

            $table->index(['user_id', 'folder_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flashcard_sets');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('flashcard_sets', function (Blueprint $table) {
            $table->uuid('folder_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('flashcard_sets', function (Blueprint $table) {
            $table->uuid('folder_id')->change();
        });
    }
};

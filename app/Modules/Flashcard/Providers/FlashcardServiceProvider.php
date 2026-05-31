<?php

namespace App\Modules\Flashcard\Providers;

use App\Modules\Flashcard\Infrastructure\Integrations\Study\EloquentFlashcardReader;
use App\Modules\Study\Application\Ports\FlashcardReaderInterface;
use Illuminate\Support\ServiceProvider;

class FlashcardServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Infrastructure/Persistence/Migrations');


        // Integrations
        $this->app->bind(
            FlashcardReaderInterface::class,
            EloquentFlashcardReader::class,
        );
    }
}

<?php

namespace App\Modules\Study\Providers;

use App\Modules\Study\Domain\Repositories\StudyItemRepositoryInterface;
use App\Modules\Study\Infrastructure\Persistence\Repositories\MongoStudyItemRepository;
use Illuminate\Support\ServiceProvider;

class StudyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Infrastructure/Persistence/Migrations');

        $this->app->bind(
            StudyItemRepositoryInterface::class,
            MongoStudyItemRepository::class,
        );
    }
}

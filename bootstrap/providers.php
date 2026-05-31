<?php

use App\Modules\Auth\Providers\AuthServiceProvider;
use App\Modules\Flashcard\Providers\FlashcardServiceProvider;
use App\Modules\Study\Providers\StudyServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    AuthServiceProvider::class,
    FlashcardServiceProvider::class,
    StudyServiceProvider::class,
];

<?php

use App\Modules\Auth\Interfaces\Controllers\CurrentUserController;
use App\Modules\Flashcard\Interfaces\Controllers\CreateFlashcardController;
use App\Modules\Flashcard\Interfaces\Controllers\CreateFolderController;
use App\Modules\Flashcard\Interfaces\Controllers\DeleteFlashcardController;
use App\Modules\Flashcard\Interfaces\Controllers\DeleteFlashcardSetController;
use App\Modules\Flashcard\Interfaces\Controllers\DeleteFolderController;
use App\Modules\Flashcard\Interfaces\Controllers\CreateFlashcardSetController;
use App\Modules\Flashcard\Interfaces\Controllers\GetFolderController;
use App\Modules\Flashcard\Interfaces\Controllers\GetFlashcardSetController;
use App\Modules\Flashcard\Interfaces\Controllers\ListFlashcardsController;
use App\Modules\Flashcard\Interfaces\Controllers\ListFlashcardSetsController;
use App\Modules\Flashcard\Interfaces\Controllers\ListFoldersController;
use App\Modules\Flashcard\Interfaces\Controllers\ListParentFoldersController;
use App\Modules\Flashcard\Interfaces\Controllers\PatchFlashcardController;
use App\Modules\Flashcard\Interfaces\Controllers\PatchFlashcardSetController;
use App\Modules\Flashcard\Interfaces\Controllers\UpdateFolderController;
use App\Modules\Study\Interfaces\Controllers\GetStudySessionController;
use App\Modules\Study\Interfaces\Controllers\GetNextStudyTaskBatchController;
use App\Modules\Study\Interfaces\Controllers\AddStudyItemReviewController;
use App\Modules\Study\Interfaces\Controllers\FinishStudySessionController;
use App\Modules\Study\Interfaces\Controllers\StartStudySessionController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/me', CurrentUserController::class);
    Route::patch('/flashcards/{flashcardId}', PatchFlashcardController::class);
    Route::delete('/flashcards/{flashcardId}', DeleteFlashcardController::class);
    Route::get('/flashcard-sets/{flashcardSetId}', GetFlashcardSetController::class);
    Route::get('/flashcard-sets/{flashcardSetId}/flashcards', ListFlashcardsController::class);
    Route::post('/flashcard-sets/{flashcardSetId}/flashcards', CreateFlashcardController::class);
    Route::patch('/flashcard-sets/{flashcardSetId}', PatchFlashcardSetController::class);
    Route::delete('/flashcard-sets/{flashcardSetId}', DeleteFlashcardSetController::class);
    Route::get('/flashcard-sets', ListFlashcardSetsController::class);
    Route::post('/flashcard-sets', CreateFlashcardSetController::class);

    Route::post('/folders', CreateFolderController::class);
    Route::get('/folders', ListFoldersController::class);
    Route::get('/folders/{folderId}/parents', ListParentFoldersController::class);
    Route::get('/folders/{folderId}', GetFolderController::class);
    Route::put('/folders/{folderId}', UpdateFolderController::class);
    Route::delete('/folders/{folderId}', DeleteFolderController::class);

    Route::post('/study-sessions/start', StartStudySessionController::class);
    Route::get('/study-sessions/{studySessionId}', GetStudySessionController::class);
    Route::post('/study-sessions/{studySessionId}/finish', FinishStudySessionController::class);
    Route::post('/study-sessions/{studySessionId}/task-batch', GetNextStudyTaskBatchController::class);
    Route::post('/study-items/{id}/reviews', AddStudyItemReviewController::class);
});

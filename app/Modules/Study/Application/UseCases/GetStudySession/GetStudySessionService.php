<?php

namespace App\Modules\Study\Application\UseCases\GetStudySession;

use App\Modules\Study\Application\DTO\StudySession\StudySessionDetailsDTO;
use App\Modules\Study\Application\Exceptions\StudySessionFinishedException;
use App\Modules\Study\Application\Exceptions\StudySessionNotFoundException;
use App\Modules\Study\Application\Mappers\StudySessionDetailsMapper;
use App\Modules\Study\Application\Ports\FlashcardReaderInterface;
use App\Modules\Study\Domain\Enums\StudyLevel;
use App\Modules\Study\Domain\Repositories\StudyItemRepositoryInterface;
use App\Modules\Study\Services\ResolveOwnedStudySessionService;

final class GetStudySessionService
{
    public function __construct(
        private ResolveOwnedStudySessionService $resolveOwnedStudySessionService,
        private FlashcardReaderInterface $flashcardReader,
        private StudyItemRepositoryInterface $studyItemRepository,
        private StudySessionDetailsMapper $mapper,
    ) {
    }

    public function execute(string $id): StudySessionDetailsDTO
    {
        $session = $this->resolveOwnedStudySessionService->execute($id);

        if ($session === null) {
            throw new StudySessionNotFoundException();
        }

        if ($session->finished_at !== null) {
            throw new StudySessionFinishedException();
        }

        $flashcardSet = $this->flashcardReader->findFlashcardSet($session->flashcard_set_id);

        if ($flashcardSet === null) {
            throw new StudySessionNotFoundException();
        }

        $flashcardsCount = $this->flashcardReader->countFlashcards($session->flashcard_set_id);
        $learnedFlashcardsCount = $this->studyItemRepository->countLevelBySession(
            $session->id,
            StudyLevel::LEARNED,
        );

        return $this->mapper->toDto(
            $session,
            $flashcardSet,
            $flashcardsCount,
            $learnedFlashcardsCount,
        );
    }
}

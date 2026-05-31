<?php

namespace App\Modules\Study\Application\UseCases\GetNextStudyTaskBatch;

use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;
use App\Modules\Shared\Domain\ValueObjects\UserId;
use App\Modules\Study\Application\DTO\Tasks\StudyTaskDTO;
use App\Modules\Study\Application\Exceptions\StudySessionFinishedException;
use App\Modules\Study\Application\Exceptions\StudySessionNotFoundException;
use App\Modules\Study\Application\Factories\StudyTaskDTOFactory;
use App\Modules\Study\Application\Ports\DTO\Flashcard\FlashcardDTO;
use App\Modules\Study\Application\Ports\FlashcardReaderInterface;
use App\Modules\Study\Domain\Aggregates\StudyItem;
use App\Modules\Study\Domain\Enums\StudyLevel;
use App\Modules\Study\Domain\Repositories\StudyItemRepositoryInterface;
use App\Modules\Study\Domain\Services\StudyBatchAllocationService;
use App\Modules\Study\Domain\ValueObjects\LevelCounts;
use App\Modules\Study\Domain\ValueObjects\StudyBatchAllocation;
use App\Modules\Study\Domain\ValueObjects\StudyItemId;
use App\Modules\Study\Services\ResolveOwnedStudySessionService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class GetNextStudyTaskBatchService
{
    public function __construct(
        private ResolveOwnedStudySessionService $resolveOwnedStudySessionService,
        private StudyItemRepositoryInterface $studyItemRepository,
        private FlashcardReaderInterface $flashcardReader,
        private StudyBatchAllocationService $studyBatchAllocationService,
        private CurrentUserProviderInterface $currentUserProvider,
        private StudyTaskDTOFactory $studyTaskDTOFactory
    ) {
    }

    public function execute(GetNextStudyTaskBatchDTO $dto): StudyTaskBatchDTO
    {
        return DB::transaction(function () use ($dto) {
            $batchSize = 10;
            $session = $this->resolveOwnedStudySessionService->execute($dto->studySessionId);

            if ($session === null) {
                throw new StudySessionNotFoundException();
            }

            if ($session->finished_at !== null) {
                throw new StudySessionFinishedException();
            }

            $flashcardsWithoutStudyItem = $this->getFlashcardsWithoutStudyItem($session->flashcard_set_id, $session->id);



            $batchAllocation = $this->studyBatchAllocationService->calculate(
                levelCounts: new LevelCounts(
                    new: $flashcardsWithoutStudyItem->count(),
                    unknown: $this->studyItemRepository->countLevelBySession($session->id, StudyLevel::UNKNOWN),
                    recognized: $this->studyItemRepository->countLevelBySession($session->id, StudyLevel::RECOGNIZED),
                    understood: $this->studyItemRepository->countLevelBySession($session->id, StudyLevel::UNDERSTOOD),
                    learned: $this->studyItemRepository->countLevelBySession($session->id, StudyLevel::LEARNED)
                ),
                batchSize: $batchSize,
            );


            $studyItems = $this->getStudyItemsForBatchAllocation($session->id, $batchAllocation);

            if ($studyItems->count() < $batchSize) {
                $createdStudyItems = $this->createStudyItems(
                    studySessionId: $session->id,
                    availableFlashcards: $flashcardsWithoutStudyItem,
                    neededCount: $batchSize - $studyItems->count(),
                    userId: $this->currentUserProvider->getId()
                );
                $createdStudyItems = $this->studyItemRepository->saveAll($createdStudyItems);
                $studyItems = $studyItems->concat($createdStudyItems->toArray());
            }

            $studyItems = $studyItems->shuffle();

            $studyTasks = $this->getStudyTasks($studyItems);

            return new StudyTaskBatchDTO(
                tasks: $studyTasks,
            );
        });
    }

    /**
     * @return Collection<array-key, StudyItem>
     */
    private function getStudyItemsForBatchAllocation(string $studySessionId, StudyBatchAllocation $batchAllocation): Collection
    {
        $studyItemsByLevel = $this->getStudyItemsKeyedByLevel($studySessionId, $batchAllocation->total());

        $allocationByLevel = [
            StudyLevel::UNKNOWN->value => $batchAllocation->unknown,
            StudyLevel::RECOGNIZED->value => $batchAllocation->recognized,
            StudyLevel::UNDERSTOOD->value => $batchAllocation->understood,
        ];

        $studyItems = new Collection();
        foreach ($allocationByLevel as $level => $quantity) {
            $studyItemsForLevel = $studyItemsByLevel->get($level)->splice(0, $quantity);
            $studyItems = $studyItems->concat($studyItemsForLevel->toArray());
        }

        return $studyItems;
    }

    /**
     * @return Collection<string, Collection<array-key, StudyItem>>
     */
    private function getStudyItemsKeyedByLevel(string $studySessionId, int $limit): Collection
    {
        $studyItemsByLevel = new Collection();

        foreach (StudyLevel::learning() as $level) {
            $studyItems = $this->studyItemRepository->getNextByLevel(
                studySessionId: $studySessionId,
                studyLevel: $level,
                limit: $limit,
            );

            $studyItemsByLevel->put($level->value, new Collection($studyItems));
        }

        return $studyItemsByLevel;
    }

    /**
     * @return Collection<array-key, FlashcardDTO>
     */
    private function getFlashcardsWithoutStudyItem(string $flashcardSetId, string $studySessionId): Collection
    {
        $flashcards = $this->flashcardReader->getFlashcards($flashcardSetId);

        $existingFlashcardIds = $this->studyItemRepository->getFlashcardIdsByStudySessionId($studySessionId);
        return new Collection($flashcards)->whereNotIn('id', $existingFlashcardIds)->values();
    }

    /**
     * @return Collection<array-key, StudyItem>
     */
    private function createStudyItems(
        string $studySessionId,
        Collection $availableFlashcards,
        int $neededCount,
        UserId $userId
    ): Collection {
        $neededCount = min($neededCount, $availableFlashcards->count());

        $createdStudyItems = new Collection();
        for ($i = 0; $i < $neededCount; $i++) {
            /** @var FlashcardDTO $flashcard */
            $flashcard = $availableFlashcards->get($i);

            $createdStudyItems->push(
                StudyItem::create(
                    id: StudyItemId::generate(),
                    studySessionId: $studySessionId,
                    userId: $userId,
                    flashcardId: $flashcard->id,
                )
            );
        }

        return $createdStudyItems;
    }

    /**
     * @param Collection<array-key, StudyItem> $studyItems
     * @return Collection<array-key, StudyTaskDTO>
     */
    private function getStudyTasks(Collection $studyItems): Collection
    {
        $studyTasks = new Collection();
        foreach ($studyItems as $studyItem) {
            $studyTasks->push(
                $this->studyTaskDTOFactory->make($studyItem)
            );
        }

        return $studyTasks;
    }


}

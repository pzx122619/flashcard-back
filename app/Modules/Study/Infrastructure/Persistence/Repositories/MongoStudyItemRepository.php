<?php

namespace App\Modules\Study\Infrastructure\Persistence\Repositories;

use App\Modules\Study\Domain\Aggregates\StudyItem;
use App\Modules\Study\Domain\Entities\Review;
use App\Modules\Study\Domain\Enums\StudyLevel;
use App\Modules\Study\Domain\Repositories\StudyItemRepositoryInterface;
use App\Modules\Study\Domain\ValueObjects\StudyItemId;
use App\Modules\Study\Infrastructure\Persistence\Mappers\StudyItemMapper;
use App\Modules\Study\Infrastructure\Persistence\Models\StudyItemDocument;
use Illuminate\Support\Collection;

final class MongoStudyItemRepository implements StudyItemRepositoryInterface
{
    public function __construct(
        private StudyItemMapper $studyItemMapper
    ) {
    }

    public function save(StudyItem $studyItem): StudyItem
    {
        $document = $this->findDocumentById($studyItem->getId());

        if ($document === null) {
            $document = new StudyItemDocument();
            $document->id = $studyItem->getId()->getValue();
        }

        $document->study_session_id = $studyItem->getStudySessionId();
        $document->user_id = $studyItem->getUserId()->getValue();
        $document->next_answer_direction = $studyItem->getNextAnswerDirection();
        $document->flashcard_id = $studyItem->getFlashcardId();
        $document->study_level = $studyItem->getStudyLevel();
        $document->next_task_type = $studyItem->getNextTaskType();
        $document->next_review_at = $studyItem->getNextReviewAt();
        $document->reviews = array_map(
            static fn (Review $review): array => $review->toArray(),
            $studyItem->getReviews(),
        );

        $document->save();

        return $this->studyItemMapper->toDomain($document);
    }

    /**
     * @param Collection<array-key, StudyItem> $studyItems
     * @return Collection<array-key, StudyItem>
     */
    public function saveAll(Collection $studyItems): Collection
    {
        $savedItems = new Collection();
        foreach ($studyItems as $studyItem) {
            $savedItems->push(
                $this->save($studyItem)
            );
        }

        return $savedItems;
    }

    public function findById(StudyItemId $id): ?StudyItem
    {
        $document = $this->findDocumentById($id);

        if ($document === null) {
            return null;
        }

        return $this->studyItemMapper->toDomain($document);
    }

    public function countLevelBySession(string $studySessionId, StudyLevel $studyLevel): int
    {
        return StudyItemDocument::query()
            ->where('study_session_id', $studySessionId)
            ->where('study_level', $studyLevel->value)
            ->count();
    }

    public function getFlashcardIdsByStudySessionId(string $studySessionId): array
    {
        return StudyItemDocument::query()
            ->where('study_session_id', $studySessionId)
            ->orderBy('next_review_at')
            ->pluck('flashcard_id')
            ->all();
    }

    public function getNextByLevel(
        string $studySessionId,
        StudyLevel $studyLevel,
        int $limit,
    ): array {
        if ($limit <= 0) {
            return [];
        }

        return StudyItemDocument::query()
            ->where('study_session_id', $studySessionId)
            ->where('study_level', $studyLevel->value)
            ->orderBy('next_review_at')
            ->limit($limit)
            ->get()
            ->map(fn (StudyItemDocument $document): StudyItem => $this->studyItemMapper->toDomain($document))
            ->all();
    }

    public function findByStudySessionIdAndFlashcardId(
        string $studySessionId,
        string $flashcardId,
    ): ?StudyItem {
        $document = StudyItemDocument::query()
            ->where('study_session_id', $studySessionId)
            ->where('flashcard_id', $flashcardId)
            ->first();

        if ($document === null) {
            return null;
        }

        return $this->studyItemMapper->toDomain($document);
    }

    private function findDocumentById(StudyItemId $id): ?StudyItemDocument
    {
        /** @var StudyItemDocument|null $document */
        $document = StudyItemDocument::query()->find($id->getValue());

        return $document;
    }

}

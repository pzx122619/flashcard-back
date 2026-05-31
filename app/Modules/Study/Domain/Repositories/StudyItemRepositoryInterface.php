<?php

namespace App\Modules\Study\Domain\Repositories;

use App\Modules\Study\Domain\Aggregates\StudyItem;
use App\Modules\Study\Domain\Enums\StudyLevel;
use App\Modules\Study\Domain\ValueObjects\StudyItemId;
use Illuminate\Support\Collection;

interface StudyItemRepositoryInterface
{
    public function save(StudyItem $studyItem): StudyItem;

    /**
     * @param Collection<array-key, StudyItem> $studyItems
     * @return Collection<array-key, StudyItem>
     */
    public function saveAll(Collection $studyItems): Collection;

    public function findById(StudyItemId $id): ?StudyItem;

    public function countLevelBySession(string $studySessionId, StudyLevel $studyLevel): int;

    /**
     * @return array<int, string>
     */
    public function getFlashcardIdsByStudySessionId(string $studySessionId): array;

    /**
     * @return array<int, StudyItem>
     */
    public function getNextByLevel(
        string $studySessionId,
        StudyLevel $studyLevel,
        int $limit,
    ): array;

    public function findByStudySessionIdAndFlashcardId(
        string $studySessionId,
        string $flashcardId,
    ): ?StudyItem;
}

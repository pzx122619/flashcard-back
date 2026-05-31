<?php

namespace App\Modules\Study\Application\UseCases\AddStudyItemReview;

use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;
use App\Modules\Study\Application\Exceptions\StudyItemNotFoundException;
use App\Modules\Study\Domain\Repositories\StudyItemRepositoryInterface;
use App\Modules\Study\Domain\ValueObjects\StudyItemId;
use Illuminate\Support\Facades\DB;

final class AddStudyItemReviewService
{
    public function __construct(
        private StudyItemRepositoryInterface $studyItemRepository,
        private CurrentUserProviderInterface $currentUserProvider,
    ) {
    }

    public function execute(AddStudyItemReviewDTO $dto): void
    {
        DB::transaction(function () use ($dto) {
            $studyItem = $this->studyItemRepository->findById(
                StudyItemId::fromString($dto->studyItemId)
            );

            if (
                $studyItem === null
                || ! $studyItem->getUserId()->equals($this->currentUserProvider->getId())
            ) {
                throw new StudyItemNotFoundException();
            }

            $studyItem->applyReview(
                result: $dto->result,
            );

            $this->studyItemRepository->save($studyItem);
        });
    }
}

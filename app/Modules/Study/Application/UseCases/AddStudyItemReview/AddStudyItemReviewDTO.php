<?php

namespace App\Modules\Study\Application\UseCases\AddStudyItemReview;

use App\Kernel\DTO\DTO;
use App\Modules\Study\Domain\Enums\ReviewResult;

readonly class AddStudyItemReviewDTO extends DTO
{
    public function __construct(
        public string $studyItemId,
        public ReviewResult $result,
    ) {
    }
}

<?php

namespace App\Modules\Study\Domain\ValueObjects;

use App\Modules\Study\Domain\Enums\AnswerDirection;

class FlashcardContent
{
    public function __construct(
        private string $front,
        private string $back,
    ) {
    }

    public function taskFront(AnswerDirection $answerDirection): string
    {
        if ($answerDirection === AnswerDirection::BACK_TO_FRONT) {
            return $this->back;
        } else {
            return $this->front;
        }
    }

    public function taskBack(AnswerDirection $answerDirection): string
    {
        if ($answerDirection === AnswerDirection::BACK_TO_FRONT) {
            return $this->front;
        } else {
            return $this->back;
        }
    }
}

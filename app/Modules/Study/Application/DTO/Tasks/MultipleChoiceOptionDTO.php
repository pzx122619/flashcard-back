<?php

namespace App\Modules\Study\Application\DTO\Tasks;

use App\Kernel\DTO\SerializableDTO;

final readonly class MultipleChoiceOptionDTO extends SerializableDTO
{
    public function __construct(
        public string $value,
        public bool $isCorrect,
    ) {
    }
}

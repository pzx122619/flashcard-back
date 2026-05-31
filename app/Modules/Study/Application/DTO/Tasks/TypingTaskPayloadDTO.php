<?php

namespace App\Modules\Study\Application\DTO\Tasks;

use App\Kernel\DTO\SerializableDTO;

final readonly class TypingTaskPayloadDTO extends SerializableDTO
{
    public function __construct(
        public string $prompt,
        public string $reveal,
    ) {
    }
}

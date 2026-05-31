<?php

namespace App\Modules\Study\Application\DTO\Tasks;

use App\Kernel\DTO\SerializableDTO;

final readonly class FlashcardTaskPayloadDTO extends SerializableDTO
{
    public function __construct(
        public string $front,
        public string $back,
    ) {
    }
}

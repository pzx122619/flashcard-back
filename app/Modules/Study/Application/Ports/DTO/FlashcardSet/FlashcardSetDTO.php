<?php

namespace App\Modules\Study\Application\Ports\DTO\FlashcardSet;

use App\Kernel\DTO\DTO;

readonly class FlashcardSetDTO extends DTO
{
    public function __construct(
        public string $id,
        public string $name,
    ) {
    }
}

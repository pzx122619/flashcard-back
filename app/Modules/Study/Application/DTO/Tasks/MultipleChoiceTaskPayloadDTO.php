<?php

namespace App\Modules\Study\Application\DTO\Tasks;

use App\Kernel\DTO\SerializableDTO;

final readonly class MultipleChoiceTaskPayloadDTO extends SerializableDTO
{
    /**
     * @param MultipleChoiceOptionDTO[] $options
     */
    public function __construct(
        public string $prompt,
        public array $options,
    ) {
    }
}

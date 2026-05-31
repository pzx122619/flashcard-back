<?php

declare(strict_types=1);

namespace App\Kernel\Responses;

use Illuminate\Http\JsonResponse;

class CreatedJsonResponse extends JsonResponse
{
    public function __construct(
        string|int $id
    ) {
        parent::__construct(['id' => $id], self::HTTP_CREATED);
    }
}

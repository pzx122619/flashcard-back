<?php

declare(strict_types=1);

namespace App\Kernel\Responses;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ErrorJsonResponse extends JsonResponse
{
    public function __construct(string $message, $status = Response::HTTP_BAD_REQUEST)
    {
        parent::__construct(['message' => $message], $status);
    }
}

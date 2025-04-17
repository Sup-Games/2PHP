<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\JsonResponse;

class ResponseService
{
    public function success(array $data, int $status = 200): JsonResponse
    {
        return new JsonResponse($data, $status);
    }

    public function error(string $message, int $status = 400): JsonResponse
    {
        return new JsonResponse(['message' => $message], $status);
    }
}

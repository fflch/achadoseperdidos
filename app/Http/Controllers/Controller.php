<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function successResponse(mixed $data, string $message = 'Operação realizada com sucesso', int $statusCode = 200): JsonResponse
    {
        return ApiResponse::success($data, $message, $statusCode);
    }

    protected function createdResponse(mixed $data, string $message = 'Recurso criado com sucesso'): JsonResponse
    {
        return ApiResponse::created($data, $message);
    }

    protected function errorResponse(string $message, string $code, array $errors = [], int $statusCode = 400): JsonResponse
    {
        return ApiResponse::error($message, $code, $errors, $statusCode);
    }

    protected function notFoundResponse(string $message = 'Recurso não encontrado'): JsonResponse
    {
        return ApiResponse::notFound($message);
    }

    protected function unauthorizedResponse(string $message = 'Não autorizado'): JsonResponse
    {
        return ApiResponse::unauthorized($message);
    }

    protected function forbiddenResponse(string $message = 'Acesso negado'): JsonResponse
    {
        return ApiResponse::forbidden($message);
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function success(mixed $data, string $message = 'Operação realizada com sucesso', int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => now()->toIso8601String(),
        ], $statusCode);
    }

    public static function created(mixed $data, string $message = 'Recurso criado com sucesso'): JsonResponse
    {
        return self::success($data, $message, 201);
    }

    public static function error(string $message, string $code, array $errors = [], int $statusCode = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'code' => $code,
            'errors' => $errors,
            'trace_id' => self::generateTraceId(),
            'timestamp' => now()->toIso8601String(),
        ], $statusCode);
    }

    public static function validationError(array $errors, string $message = 'Dados inválidos'): JsonResponse
    {
        return self::error($message, 'VALIDACAO_FALHOU', $errors, 422);
    }

    public static function notFound(string $message = 'Recurso não encontrado'): JsonResponse
    {
        return self::error($message, 'RECURSO_NAO_ENCONTRADO', [], 404);
    }

    public static function unauthorized(string $message = 'Não autorizado'): JsonResponse
    {
        return self::error($message, 'NAO_AUTORIZADO', [], 401);
    }

    public static function forbidden(string $message = 'Acesso negado'): JsonResponse
    {
        return self::error($message, 'ACESSO_NEGADO', [], 403);
    }

    public static function serverError(string $message = 'Erro interno do servidor'): JsonResponse
    {
        return self::error($message, 'ERRO_INTERNO', [], 500);
    }

    private static function generateTraceId(): string
    {
        return sprintf('%08x-%04x-%04x-%04x-%012x',
            random_int(0, 0xFFFFFFFF),
            random_int(0, 0xFFFF),
            random_int(0, 0xFFFF),
            random_int(0, 0xFFFF),
            random_int(0, 0xFFFFFFFFFFFF)
        );
    }
}

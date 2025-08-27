<?php

namespace App\Http\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Throwable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Pagination\Paginator;
use Symfony\Component\HttpFoundation\Response;
use App\Exceptions\MyException;

trait ApiResponse
{
    private function shouldIncludeDebugDetails(): bool
    {
        return (bool) config('api.debug_details', false);
    }

    private function getDebugInfo(?Throwable $exception): array
    {
        if (!$this->shouldIncludeDebugDetails()) {
            return [];
        }

        $debug = [
            'timestamp' => now()->toIso8601String(),
            'debug_mode' => true,
        ];

        if ($exception) {
            $debug['exception'] = [
                'type' => get_class($exception),
                'message' => $exception->getMessage(),
                'file' => basename($exception->getFile()),
                'line' => $exception->getLine(),
                'trace' => $exception->getTrace(),
            ];
        }

        return $debug;
    }

    private function apiResponse(
        bool $success,
        string $message,
        mixed $data = null,
        int $statusCode = Response::HTTP_OK,
        ?array $errors = null,
        ?Throwable $exception = null,
        array $meta = [],
        array $headers = []
    ): JsonResponse {
        $response = [
            'success' => $success,
            'status_code' => $statusCode,
            'message' => $message,
        ];

        if (!is_null($data) && $statusCode !== Response::HTTP_NO_CONTENT) {
            $response['data'] = $data;
        }

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        if (!empty($meta)) {
            $response['meta'] = $meta;
        }

        if ($debug = $this->getDebugInfo($exception)) {
            $response['_debug'] = $debug;
        }

        $jsonOptions = JSON_UNESCAPED_UNICODE;
        if ($this->shouldIncludeDebugDetails()) {
            $jsonOptions |= JSON_PRETTY_PRINT;
        }

        return response()->json($response, $statusCode, $headers, $jsonOptions);
    }

    protected function success(
        string $message = 'تمت العملية بنجاح.',
        mixed $data = null,
        ?int $statusCode = null
    ): JsonResponse {
        return $this->apiResponse(
            success: true,
            message: $message,
            data: $data,
            statusCode: $statusCode ?? Response::HTTP_OK
        );
    }

    protected function error(
        string $message = 'حدث خطأ أثناء تنفيذ العملية.',
        ?int $statusCode = null,
        ?array $errors = null,
        ?Throwable $exception = null
    ): JsonResponse {
        return $this->apiResponse(
            success: false,
            message: $message,
            data: null,
            statusCode: $statusCode ?? Response::HTTP_BAD_REQUEST,
            errors: $errors ?? [],
            exception: $exception
        );
    }

    protected function myExceptionError(
        MyException $e,
        ?string $message = null,
        ?int $statusCode = null,
        ?array $errors = null,
        mixed $data = null
    ): JsonResponse {
        return $this->apiResponse(
            success: false,
            message: $message ?? $e->getMessage(),
            statusCode: $statusCode ?? $e->status,
            data: $data ?? $e->data,
            errors: $errors ?? $e->errors,
            exception: $e
        );
    }

    protected function ExceptionError(Throwable $e, ?string $message = null, ?int $statusCode = null, ?array $errors = null): JsonResponse
    {
        return $this->error(
            message: $message ?? 'حدث خطأ غير متوقع.',
            statusCode: $statusCode ?? Response::HTTP_INTERNAL_SERVER_ERROR,
            errors: $errors ?? [],
            exception: $e
        );
    }

    protected function validationError(ValidationException $e): JsonResponse
    {
        return $this->error(
            message: 'فشلت عملية التحقق من البيانات.',
            statusCode: Response::HTTP_UNPROCESSABLE_ENTITY,
            errors: $e->errors(),
            exception: $e
        );
    }

    protected function paginatedSuccess(
        LengthAwarePaginator|Paginator $paginator,
        string $message = 'تم استرجاع البيانات بنجاح.',
        int $statusCode = Response::HTTP_OK
    ): JsonResponse {
        $paginationData = [
            'current_page' => $paginator->currentPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'last_page' => $paginator->lastPage(),
            'path' => $paginator->path(),
            'next_page_url' => $paginator->nextPageUrl(),
            'prev_page_url' => $paginator->previousPageUrl(),
        ];

        return $this->apiResponse(
            true,
            $message,
            $paginator->items(),
            $statusCode,
            [],
            null,
            ['pagination' => $paginationData]
        );
    }

    protected function resource(
        mixed $resource,
        string $message = 'تم تحميل المورد بنجاح.',
        int $statusCode = Response::HTTP_OK
    ): JsonResponse {
        $data = $resource->response()->getData(true);
        if (isset($data['data']) && is_array($data['data'])) {
            $data = $data['data'];
        }
        return $this->success($message, $data, $statusCode);
    }
}

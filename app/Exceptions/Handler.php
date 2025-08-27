<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Handler extends ExceptionHandler
{
    /**
     * Handle unauthenticated requests.
     */
    protected function unauthenticated($request, AuthenticationException $exception): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        return redirect()->guest(route('filament.admin.auth.login'));
    }

    /**
     * Render the exception.
     */
    public function render($request, Throwable $e): JsonResponse|\Symfony\Component\HttpFoundation\Response
    {
        // Handle API JSON responses
        if ($request->expectsJson() || $request->is('api/*')) {
            return $this->handleApiException($request, $e);
        }

        // Handle Filament admin panel exceptions
        if ($request->is('admin/*')) {
            return parent::render($request, $e);
        }

        return parent::render($request, $e);
    }

    /**
     * Handle API exceptions.
     */
    protected function handleApiException($request, Throwable $e): JsonResponse
    {
        if ($e instanceof MyException) {
            $response = [
                'success' => false,
                'status_code' => $e->status,
                'message' => $e->getMessage(),
            ];

            if (!empty($e->errors)) {
                $response['errors'] = $e->errors;
            }

            if (!is_null($e->data)) {
                $response['data'] = $e->data;
            }

            if (config('app.debug')) {
                $response['_debug'] = [
                    'exception' => get_class($e),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ];
            }

            return response()->json($response, $e->status, [], JSON_UNESCAPED_UNICODE);
        }

        // Default API error response
        $statusCode = method_exists($e, 'getStatusCode') 
            ? $e->getStatusCode() 
            : Response::HTTP_INTERNAL_SERVER_ERROR;

        $response = [
            'success' => false,
            'message' => $e->getMessage(),
        ];

        if (config('app.debug')) {
            $response['debug'] = [
                'exception' => get_class($e),
                'trace' => $e->getTrace(),
            ];
        }

        return response()->json($response, $statusCode);
    }
}

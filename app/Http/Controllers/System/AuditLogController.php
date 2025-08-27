<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models;
use App\Http\Requests\System\AuditLogRequest; // For filtering/searching
use App\Http\Resources\System\AuditLogResource;
use App\Http\Traits\ApiResponse;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use Illuminate\Http\JsonResponse;

class AuditLogController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the audit logs.
     * This method allows filtering and pagination of audit logs.
     *
     * @param AuditLogRequest $request The validated request containing filter parameters.
     * @return JsonResponse
     * TODO: Implement robust authorization check (e.g., only specific roles can access)
     */
    public function index(AuditLogRequest $request): JsonResponse
    {
        try {
            $query = AuditLog::query();

            // Apply filters based on request parameters using scopes
            if ($request->has('user_id')) {
                $query->byUser($request->user_id);
            }
            if ($request->has('event')) {
                $query->byEvent($request->event);
            }
            if ($request->has('entity')) {
                $query->byEntity($request->entity);
            }
            if ($request->has('entity_id')) {
                $query->byEntityId($request->entity_id);
            }
            if ($request->has('ip_address')) {
                $query->byIpAddress($request->ip_address);
            }
            if ($request->has('start_date')) {
                $query->byDateRange($request->start_date, $request->end_date);
            }

            // Order by created_at in descending order (latest first)
            $query->orderBy('created_at', 'desc');

            // Paginate results
            $perPage = $request->input('per_page', 15); // Default to 15 items per page
            $auditLogs = $query->with('user')->paginate($perPage); // Eager load user relationship

            return $this->paginatedSuccess(
                $auditLogs,
                'تم جلب سجلات التدقيق بنجاح.',

            );
        } catch (Throwable $e) {
            return $this->error(
                'فشل جلب سجلات التدقيق.',
                Response::HTTP_INTERNAL_SERVER_ERROR,
                [
                    'dev_msg' =>                'Failed to retrieve audit logs.'
                ]
            );
        }
    }

    /**
     * Display the specified audit log.
     *
     * @param int $id The ID of the audit log.
     * @return JsonResponse
     * TODO: Implement robust authorization check (e.g., only specific roles can access)
     */
    public function show(int $id): JsonResponse
    {
        try {
            $auditLog = AuditLog::with('user')->find($id);
            if (!$auditLog) {
                return $this->error(
                    'سجل التدقيق غير موجود.',
                    Response::HTTP_NOT_FOUND,
                );
            }

            return $this->success(
                'تم جلب سجل التدقيق بنجاح.',
                new AuditLogResource($auditLog),

            );
        } catch (Throwable $e) {
            return $this->error(
                $e,
                'فشل جلب سجل التدقيق.',


            );
        }
    }

    /**
     * Internal method to create an audit log entry.
     * This method is typically called internally by the system, not via an API endpoint.
     *
     * @param int|null $userId The ID of the user who performed the action (nullable for system actions).
     * @param string $event The event type (e.g., 'user_created', 'booking_updated').
     * @param string|null $entity The entity type (e.g., 'User', 'Booking').
     * @param int|null $entityId The ID of the entity.
     * @param array|null $oldValues Old values of the entity (JSON).
     * @param array|null $newValues New values of the entity (JSON).
     * @param string|null $ipAddress IP address from which the action originated.
     * @param string|null $userAgent User agent string.
     * @return AuditLog
     * TODO: Consider making this a dedicated service or using an observer pattern for cleaner logging.
     */
    public static function createLog(
        ?int $userId,
        string $event,
        ?string $entity = null,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): AuditLog {
        return AuditLog::create([
            'user_id' => $userId,
            'event' => $event,
            'entity' => $entity,
            'entity_id' => $entityId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $ipAddress ?? request()->ip(), // Use current request IP if not provided
            'user_agent' => $userAgent ?? request()->header('User-Agent'), // Use current request User-Agent
            'created_at' => now(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RoleRequest;
use App\Http\Resources\Auth\RoleResource;
use App\Http\Traits\ApiResponse;
use App\Models\Role;
use App\Models\RolePermission;
use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\QueryException;
use Throwable;
use Illuminate\Validation\Rule;



class RoleController extends Controller
{
    use ApiResponse;
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->query('per_page', 10);
            $roles = Role::with('permissions')->paginate($perPage);

            return $this->paginatedSuccess(
                $roles,

            );
        } catch (Throwable $e) {
            return  $this->ExceptionError(
                $e,
                'Failed to retrieve roles.',


            );
        }
    }

    public function store(RoleRequest $request): JsonResponse
    {
        try {
            $role = Role::create($request->validated());

            return $this->resource(
                RoleResource::make($role),
                'Role created successfully.',
                Response::HTTP_OK,

            );
        } catch (QueryException $e) {
            // Handle database specific errors, e.g., unique constraint violation not caught by request validation
            if ($e->getCode() === '23000') { // SQLSTATE for integrity constraint violation
                return $this->error(
                    'Failed to create role: Duplicate key or constraint violation.',
                    Response::HTTP_CONFLICT,
                    ['exception' => $e, 'dev_msg' => 'Database integrity constraint violation: ' . $e->getMessage(), 'code' => 'DUPLICATE_ENTRY']
                );
            }
            return  $this->ExceptionError(
                $e,
                'Failed to create role.',

            );
        } catch (Throwable $e) {
            return  $this->ExceptionError(
                $e,
                'Failed to create role.',


            );
        }
    }

    public function show(Role $role): JsonResponse
    {
        try {
            // Eager load permissions for the role
            $role->load('permissions');

            return $this->resource(
                RoleResource::make($role),
                'Role retrieved successfully.',
                Response::HTTP_OK,
                ['dev_msg' => 'Details of a specific role with its permissions.']
            );
        } catch (Throwable $e) {
            return  $this->ExceptionError(
                $e,
                'Failed to retrieve role.',


            );
        }
    }
    public function update(RoleRequest $request, Role $role): JsonResponse
    {
        try {
            $role->update($request->validated());
            $role->load('permissions'); // Reload permissions after update if needed

            return $this->resource(
                RoleResource::make($role),
                'Role updated successfully.',
                Response::HTTP_OK,

            );
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return $this->ExceptionError(
                    $e,
                    'Failed to update role: Duplicate key or constraint violation.',
                    Response::HTTP_CONFLICT,
                    ['code' => 'DUPLICATE_ENTRY']
                );
            }
            return  $this->ExceptionError(
                $e,
                'Failed to update role.',


            );
        } catch (Throwable $e) {
            return  $this->ExceptionError(
                $e,
                'Failed to update role.',

            );
        }
    }

    public function destroy(Role $role): JsonResponse
    {
        try {
            // Check for dependencies before deleting if onDelete('restrict') is used in migrations
            // For example, if users are assigned to this role, deletion might fail.
            // You might want to handle this gracefully.
            // If the foreign key constraint is set to RESTRICT, the database will prevent deletion.
            // Catching QueryException with code 23000 (Integrity constraint violation) is key.

            $role->delete();

            return $this->success(
                'Role deleted successfully.',

                ['dev_msg' => 'Role removed from the database.']
            );
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') { // SQLSTATE for integrity constraint violation
                return $this->error(
                    'Cannot delete role: It is currently assigned to users or has associated permissions.',
                    Response::HTTP_CONFLICT, // 409 Conflict
                    ['exception' => $e, 'dev_msg' => 'Cannot delete role due to foreign key constraint: ' . $e->getMessage(), 'code' => 'DELETE_CONSTRAINT_VIOLATION']
                );
            }
            return $this->error(
                'Failed to delete role.',


            );
        } catch (Throwable $e) {
            return $this->error(
                'Failed to delete role.',


            );
        }
    }
    public function assignRolePermission(Request $request, Role $role): JsonResponse
    {
        // Manually validate as RolePermissionRequest expects role_id in body, not path
        $validated = $request->validate([
            'permission' => [
                'required',
                'string',
                'max:50',
                Rule::unique('role_permissions')->where(function ($query) use ($role) {
                    return $query->where('role_id', $role->id);
                }),
            ],
            'description' => ['nullable', 'string'],
            'priority_level' => ['nullable', 'integer', 'min:1'],
        ], [
            'permission.unique' => 'هذا الإذن موجود بالفعل لهذا الدور.',
            // Add other custom messages as needed
        ]);

        try {
            $rolePermission = $role->permissions()->create([
                'permission' => $validated['permission'],
                'description' => $validated['description'] ?? null,
                'priority_level' => $validated['priority_level'] ?? null,
            ]);

            return $this->success(
                'Permission assigned to role successfully.',
                $rolePermission, // Return the created permission record
                null,
                ['dev_msg' => 'Permission assigned to role: ' . $role->name]
            );
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return $this->error(
                    'Failed to assign permission: Duplicate entry.',
                    Response::HTTP_CONFLICT,
                    ['exception' => $e, 'dev_msg' => 'Database integrity constraint violation: ' . $e->getMessage(), 'code' => 'DUPLICATE_ENTRY']
                );
            }
            return $this->error(
                'Failed to assign permission to role.',


            );
        } catch (Throwable $e) {
            return $this->error(
                'Failed to assign permission to role.',


            );
        }
    }

    public function revokeRolePermission(Role $role, string $permission): JsonResponse
    {
        try {
            $deleted = $role->permissions()->where('permission', $permission)->delete();

            if ($deleted === 0) {
                return $this->error(
                    'Permission not found for this role.',
                    Response::HTTP_NOT_FOUND,
                    ['dev_msg' => 'Attempted to revoke a non-existent permission from role.']
                );
            }

            return $this->success(
                'Permission revoked from role successfully.',

            );
        } catch (Throwable $e) {
            return $this->error(
                'Failed to revoke permission from role.',


            );
        }
    }

    public function assignUserPermission(Request $request, User $user): JsonResponse
    {
        // Manually validate as UserPermissionRequest expects user_id in body, not path
        $validated = $request->validate([
            'permission' => [
                'required',
                'string',
                'max:50',
                Rule::unique('user_permissions')->where(function ($query) use ($user) {
                    return $query->where('user_id', $user->id);
                }),
            ],
        ], [
            'permission.unique' => 'هذا الإذن موجود بالفعل لهذا المستخدم.',
            // Add other custom messages as needed
        ]);

        try {
            $userPermission = $user->permissions()->create([
                'permission' => $validated['permission'],
            ]);

            return $this->success(
                'Permission assigned to user successfully.',
                $userPermission,

            );
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return  $this->ExceptionError(
                    $e,
                    'Failed to assign permission: Duplicate entry.',
                    Response::HTTP_CONFLICT,

                );
            }
            return $this->error(
                'Failed to assign permission to user.',


            );
        } catch (Throwable $e) {
            return  $this->ExceptionError(
                $e,
                'Failed to assign permission to user.',

            );
        }
    }

    public function revokeUserPermission(User $user, string $permission): JsonResponse
    {
        try {
            $deleted = $user->permissions()->where('permission', $permission)->delete();

            if ($deleted === 0) {
                return $this->error(
                    'Permission not found for this user.',
                    Response::HTTP_NOT_FOUND,
                );
            }

            return $this->success(
                'Permission revoked from user successfully.',

            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
                $e,
                'Failed to revoke permission from user.'

            );
        }
    }
}

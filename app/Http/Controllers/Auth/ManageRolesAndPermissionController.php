<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\assignPermissionForRoleRequest;
use App\Http\Requests\Auth\assignPermissionForUserRequest;
use App\Http\Traits\ApiResponse;
use App\Models\RolePermission;
use App\Models\UserPermission;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ManageRolesAndPermissionController extends Controller
{
    use ApiResponse;

    public function assignRolePermissions(assignPermissionForRoleRequest $request): JsonResponse
    {
        // TODO: أضف فحص الترخيص إذا كان المستخدم الحالي يمكنه تعيين صلاحيات الدور
        // e.g., $this->authorize('assign-role-permissions');
        $user = Auth::user();

        $roleId = $request->role_id;
        // استخدم validated() للحصول صراحةً على مصفوفة 'permissions' التي تم التحقق منها
        $permissions = $request->validated('permissions');

        try {
            DB::beginTransaction();

            // مسح الصلاحيات الموجودة للدور
            RolePermission::where('role_id', $roleId)->delete();

            // إدراج الصلاحيات الجديدة
            $permissionsData = array_map(function ($permission) use ($roleId) {
                return [
                    'role_id' => $roleId,
                    'permission' => $permission,
                    // TODO: ضع في اعتبارك إضافة وصف و priority_level إذا لزم الأمر من الطلب
                ];
            }, $permissions);

            RolePermission::insert($permissionsData);

            DB::commit();
            return $this->success('تم تعيين الصلاحيات للدور بنجاح.',);
        } catch (Throwable $e) {
            DB::rollBack();
            // TODO: سجل الاستثناء للتصحيح
            return $this->ExceptionError($e, 'فشل في تعيين الصلاحيات للدور.',);
        }
    }


    public function assignPermissionForUser(assignPermissionForUserRequest $request): JsonResponse
    {
        // TODO: أضف فحص الترخيص إذا كان المستخدم الحالي يمكنه تعيين صلاحيات المستخدم
        // e.g., $this->authorize('assign-user-permissions');

        $userId = $request->user_id;
        // استخدم validated() للحصول صراحةً على مصفوفة 'permissions' التي تم التحقق منها
        $permissions = $request->validated('permissions');

        try {
            DB::beginTransaction();

            // مسح الصلاحيات المباشرة الموجودة للمستخدم
            UserPermission::where('user_id', $userId)->delete();

            // إدراج الصلاحيات المباشرة الجديدة
            $permissionsData = array_map(function ($permission) use ($userId) {
                return [
                    'user_id' => $userId,
                    'permission' => $permission,
                ];
            }, $permissions);

            UserPermission::insert($permissionsData);

            DB::commit();
            return $this->success('تم تعيين الصلاحيات للمستخدم بنجاح.', [], Response::HTTP_CREATED);
        } catch (Throwable $e) {
            DB::rollBack();
            // TODO: سجل الاستثناء للتصحيح
            return $this->error('فشل في تعيين الصلاحيات للمستخدم.', Response::HTTP_INTERNAL_SERVER_ERROR, [], $e);
        }
    }
}

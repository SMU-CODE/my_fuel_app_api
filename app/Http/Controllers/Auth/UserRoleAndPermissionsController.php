<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\GetUserRoleAndPermissionsRequest;
use App\Http\Requests\Auth\RolePermissionRequest;
use App\Http\Requests\Auth\UserPermissionRequest;
use App\Http\Resources\Auth\UserResource;
use App\Http\Traits\ApiResponse;
use App\Models\RolePermission;
use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class UserRoleAndPermissionsController extends Controller
{
    use ApiResponse;


    public function getMyRole(): JsonResponse
    {
        $user = Auth::user();
        try {
            // استرداد المستخدم مع دوره
            // معرف المستخدم تم التحقق منه والمصادقة عليه بالفعل بواسطة FormRequest
            $user = User::with('role')->findOrFail($user->id);

            return $this->success('تم جلب الدور بنجاح.', [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'role' => $user->role ? ['id' => $user->role->id, 'name' => $user->role->name, 'key' => $user->role->key] : null,
            ]);
        } catch (Throwable $e) {

            return $this->ExceptionError($e, 'فشل في جلب الدور.',);
        }
    }


    public function getMyRoleAndPermissions(): JsonResponse
    {
        try {

            $user = Auth::user();
            // الحصول على جميع صلاحيات المستخدم
            $allPermissions = $user->getAllPermissions();

            return $this->success('تم جلب الدور والصلاحيات بنجاح.', [
                'role' => $user->role ? ['id' => $user->role->id, 'name' => $user->role->name, 'key' => $user->role->key] : null,
                'permissions' => $allPermissions->toArray(),
            ]);
        } catch (Throwable $e) {
            // TODO: سجل الاستثناء للتصحيح
            return $this->ExceptionError($e, 'فشل في جلب الدور والصلاحيات.',);
        }
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Filament\Facades\Filament;

class RedirectIfUnauthorized
{
    public function handle(Request $request, Closure $next, string $permission = null)
    {
        // إذا لم يتم تحديد صلاحية، نسمح بالمرور
        if ($permission === null) {
            return $next($request);
        }

        // التحقق من تسجيل الدخول
        if (!auth()->check()) {
            return redirect()->route('filament.admin.auth.login');
        }

        // التحقق من الصلاحية
        if (!auth()->user()->can($permission)) {
            return redirect()->to(Filament::getUrl('unauthorized'));
        }

        return $next($request);
    }
}

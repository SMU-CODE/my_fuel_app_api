<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyIsAdmin
{
    protected array $allowedRoutes = [
        'filament.admin.auth.login',
        'filament.admin.auth.password.reset',
        'filament.admin.auth.password.request',
        'filament.admin.auth.password.reset',
        'filament.admin.pages.unauthorized'
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (in_array($request->route()?->getName(), $this->allowedRoutes)) {
            return $next($request);
        }

        if (!auth()->check()) {
            return redirect()->route('filament.admin.auth.login')
                ->with('error', 'يجب تسجيل الدخول أولاً');
        }

        $user = auth()->user();

        if (!$user->isActive()) {
            auth()->logout();
            return redirect()->route('filament.admin.auth.login')
                ->with('error', 'حسابك غير نشط. يرجى التواصل مع المسؤول.');
        }

        if ($user->isExpired()) {
            auth()->logout();
            return redirect()->route('filament.admin.auth.login')
                ->with('error', 'انتهت صلاحية حسابك. يرجى تجديد الاشتراك.');
        }

        if (!$user->hasRole('admin')) {
            return redirect()->route('filament.admin.pages.unauthorized');
            abort(403, 'غير مصرح بالوصول - يجب أن تكون مديرًا');
        }

        if (!$user->hasRole('admin')) {
            return redirect()->route('filament.admin.pages.unauthorized')
                ->withHeaders([
                    'X-Unauthorized-Redirect' => 'true',
                    'Cache-Control' => 'no-store'
                ]);
        }

        return $next($request);
    }
}

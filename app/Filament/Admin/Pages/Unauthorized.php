<?php

namespace App\Filament\Admin\Pages;

use Filament\Pages\Page;

class Unauthorized extends Page
{
    protected static ?string $routeName = 'filament.admin.pages.unauthorized';
    
    protected static string $view = 'filament.admin.pages.unauthorized';
    
    protected static ?string $title = 'صلاحيات محدودة';
    
    protected static ?string $navigationLabel = 'غير مصرح بالوصول';
    
    protected static bool $shouldRegisterNavigation = false;
    
    protected static bool $shouldRegisterNavigationWhenNotAuthorized = false;
    
    public static function canAccess(): bool
    {
        // يسمح بالوصول فقط عند التوجيه من الميدلوير
        return request()->header('referer') !== null;
    }
}

#!/bin/bash

php artisan make:filament-resource PasswordResetRequest
php artisan make:filament-resource PersonalAccessToken
php artisan make:filament-resource Verification
php artisan make:filament-resource RolePermission
php artisan make:filament-resource UserPermission

echo "✅ All Laravel artisan commands executed successfully!"


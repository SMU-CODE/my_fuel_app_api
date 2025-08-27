<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->truncateTables();

        $this->seedRoles();
        $this->seedFuelTypes();
        $this->seedPeriods();
        $this->seedStations();
        $this->seedPermissions();

        $this->seedUsers();
        $this->seedRolePermissions();
    }

    protected function truncateTables()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('role_permissions')->truncate();
        DB::table('permissions')->truncate();
        DB::table('users')->truncate();
        DB::table('periods')->truncate();
        DB::table('fuel_types')->truncate();
        DB::table('roles')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    protected function seedRoles()
    {
        $roles = [
            [
                'key' => 'admin',
                'name' => 'مدير النظام',
                'description' => 'مدير النظام مع صلاحيات كاملة',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'station_manager',
                'name' => 'مدير المحطة',
                'description' => 'يدير محطات الوقود والحجوزات',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'station_worker',
                'name' => 'عامل محطة',
                'description' => 'مسؤول عن تعبئة الوقود في المحطة',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'user',
                'name' => 'مستخدم عادي',
                'description' => 'مستخدم عادي يمكنه حجز الوقود',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('roles')->insert($roles);
    }
   protected function seedStations()
    {
        $stations = [
            [
                'name' => 'محطة الأمل',
                'location' => 'مارب، شارع صنعاء',
                'about' => 'محطة وقود حديثة وخدمة ممتازة',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'محطة السلام',
                'location' => 'مارب، شارع الشيخ عثمان',
                'about' => 'خدمة سريعة وسلسة',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('stations')->insert($stations);
    }

    protected function seedFuelTypes()
    {
        $fuelTypes = [
            [
                'name' => 'بترول',
                'is_active' => true,
                'price_per_liter' => 350,
                'currency' => 'ر.ي',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ديزل',
                'is_active' => true,
                'price_per_liter' => 400,
                'currency' => 'ر.ي',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'غاز',
                'is_active' => true,
                'price_per_liter' => 300,
                'currency' => 'ر.ي',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('fuel_types')->insert($fuelTypes);
    }

    protected function seedPeriods()
    {
        $periods = [
            [
                'name' => 'الفترة الصباحية (6 صباحًا - 12 ظهرًا)',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'فترة بعد الظهر (12 ظهرًا - 6 مساءً)',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'الفترة المسائية (6 مساءً - 12 صباحًا)',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('periods')->insert($periods);
    }

    protected function seedPermissions()
    {
        $permissions = [
            ['name' => 'manage-users', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'manage-stations', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'manage-vehicles', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'manage-bookings', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'set-prices', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'manage-own-station', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'confirm-bookings', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'update-station-info', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'create-booking', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'manage-own-vehicles', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'view-audit-logs', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'export-data', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'view-reports', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'scan-qr-code', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'fill-fuel', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('permissions')->insert($permissions);
    }

    protected function seedUsers()
    {
        $users = [
            [
                'name' => 'معمر العامري',
                'is_active' => true,
                'phone_number' => '00967777123777',
                'email' => 'mu@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('mu77'),
                'role_id' => 1,
                'station_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],[
                'name' => 'user1',
                'is_active' => true,
                'phone_number' => '00967711711711',
                'email' => 'user1@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('mu77'),
                'role_id' => 4,
                'station_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ], [
                'name' => 'معمر 2',
                'is_active' => true,
                'phone_number' => '00967733733733',
                'email' => 'm73@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('mu77'),
                'role_id' => 1,
                'station_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('users')->insert($users);
    }
    
    protected function seedRolePermissions()
    {
        $rolePermissions = [
            ['role_id' => 1, 'permission' => 'manage-users', 'description' => 'يمكنه إدارة جميع المستخدمين (إنشاء، تحديث، حذف)', 'priority_level' => 1],
            ['role_id' => 1, 'permission' => 'manage-stations', 'description' => 'يمكنه إدارة جميع المحطات', 'priority_level' => 1],
            ['role_id' => 1, 'permission' => 'manage-vehicles', 'description' => 'يمكنه إدارة جميع المركبات', 'priority_level' => 1],
            ['role_id' => 1, 'permission' => 'manage-bookings', 'description' => 'يمكنه إدارة جميع الحجوزات', 'priority_level' => 1],
            ['role_id' => 1, 'permission' => 'set-prices', 'description' => 'يمكنه تحديد أسعار الوقود على مستوى النظام', 'priority_level' => 1],
            ['role_id' => 1, 'permission' => 'view-audit-logs', 'description' => 'يمكنه الاطلاع على سجلات التدقيق', 'priority_level' => 1],
            ['role_id' => 1, 'permission' => 'export-data', 'description' => 'يمكنه تصدير البيانات من النظام', 'priority_level' => 1],
            ['role_id' => 1, 'permission' => 'view-reports', 'description' => 'يمكنه عرض التقارير والإحصائيات', 'priority_level' => 1],

            ['role_id' => 2, 'permission' => 'manage-own-station', 'description' => 'يمكنه إدارة المحطة المخصصة له فقط', 'priority_level' => 2],
            ['role_id' => 2, 'permission' => 'confirm-bookings', 'description' => 'يمكنه تأكيد الحجوزات التي تتم في محطته', 'priority_level' => 2],
            ['role_id' => 2, 'permission' => 'update-station-info', 'description' => 'يمكنه تحديث المعلومات اليومية للمحطة (مثل كمية الوقود)', 'priority_level' => 2],
            ['role_id' => 2, 'permission' => 'view-reports', 'description' => 'يمكنه عرض التقارير الخاصة بمحطته', 'priority_level' => 2],
            
            ['role_id' => 3, 'permission' => 'scan-qr-code', 'description' => 'يمكنه مسح رمز الاستجابة السريع للسيارة للتحقق من الحجز', 'priority_level' => 3],
            ['role_id' => 3, 'permission' => 'fill-fuel', 'description' => 'يمكنه تعبئة الوقود للمركبات بعد التحقق من الحجز', 'priority_level' => 3],
            
            ['role_id' => 4, 'permission' => 'create-booking', 'description' => 'يمكنه إنشاء حجز وقود', 'priority_level' => 4],
            ['role_id' => 4, 'permission' => 'manage-own-vehicles', 'description' => 'يمكنه إدارة مركباته الخاصة', 'priority_level' => 4],
        ];

        DB::table('role_permissions')->insert($rolePermissions);
    }
}


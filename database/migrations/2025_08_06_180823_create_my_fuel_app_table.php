<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {   Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->nullable()->index('audit_logs_user_id_foreign');
            $table->string('event', 100);
            $table->string('entity', 100)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->dateTime('booked_at')->useCurrent();
            $table->enum('type', ['Direct', 'ForFriend', 'Other', 'Online']);
            $table->enum('status', ['Pending', 'Confirmed', 'Completed', 'Cancelled'])->default('Pending');
            $table->decimal('fuel_amount', 10);
            $table->decimal('total_price', 10)->nullable()->default(0);
            $table->enum('payment_method', ['cash', 'credit_card', 'online'])->nullable()->default('cash');
            $table->text('notes')->nullable();
            $table->dateTime('cancellation_date')->nullable();
            $table->dateTime('completion_date')->nullable();
            $table->dateTime('deleted_at')->nullable();
            $table->unsignedBigInteger('user_id')->index('bookings_user_id_foreign');
            $table->unsignedBigInteger('station_id')->index('bookings_station_id_foreign');
            $table->string('vehicle_qr_code', 50)->index('bookings_vehicle_qr_code_foreign');
            $table->unsignedBigInteger('vehicle_id')->index('bookings_vehicle_id_foreign');
            $table->unsignedBigInteger('fuel_type_id')->index('bookings_fuel_type_id_foreign');
            $table->unsignedBigInteger('station_daily_info_id')->index('bookings_station_daily_info_id_foreign');
            $table->unsignedBigInteger('period_id')->default(1)->index('bookings_period_id_foreign');
            $table->dateTime('updated_at')->nullable();
            $table->dateTime('created_at')->useCurrent();
        });

        Schema::create('fuel_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 50)->unique();
            $table->boolean('is_active')->default(true);
            $table->decimal('price_per_liter', 10)->default(0);
            $table->string('currency', 3)->default('ر.ي');
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->index('notifications_user_id_foreign');
            $table->string('title', 255);
            $table->text('message');
            $table->string('type', 50)->nullable();
            $table->boolean('is_read')->default(false);
            $table->dateTime('read_at')->nullable();
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->nullable()->default('medium');
            $table->string('action_url', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('password_reset_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('identifier')->comment('البريد أو رقم الهاتف');
            $table->enum('type', ['email', 'phone'])->default('email');
            $table->string('reset_token')->unique()->comment('رمز إعادة التعيين');
            $table->timestamp('expires_at')->comment('تاريخ انتهاء الرمز');
            $table->timestamp('used_at')->nullable()->comment('تاريخ الاستخدام إن تم');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();

            $table->index(['identifier', 'type']);
        });

        Schema::create('periods', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 50);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();

            $table->unique(['name', 'guard_name']);
        });

        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('tokenable_type', 255);
            $table->unsignedBigInteger('tokenable_id');
            $table->text('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['tokenable_type', 'tokenable_id']);
        });

        Schema::create('pricing_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('fuel_type_id')->index('pricing_histories_fuel_type_id_foreign');
            $table->decimal('price_per_liter', 10);
            $table->dateTime('start_date')->useCurrent();
            $table->dateTime('end_date')->nullable();
            $table->unsignedBigInteger('setter_id')->nullable()->index('pricing_histories_setter_id_foreign');
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('role_id');
            $table->string('permission', 50);
            $table->text('description')->nullable();
            $table->tinyInteger('priority_level')->nullable()->default(1);

            $table->unique(['role_id', 'permission']);
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('key', 30)->unique();
            $table->string('name', 50);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('station_daily_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('fuel_type_id')->default(1)->index('station_daily_infos_fuel_type_id_foreign');
            $table->unsignedBigInteger('station_id')->nullable();
            $table->unsignedInteger('max_bookings')->default(0);
            $table->unsignedInteger('curr_bookings_total')->default(0);
            $table->decimal('shipped_amount', 10);
            $table->decimal('received_amount', 10);
            $table->decimal('expected_shipment', 10)->nullable()->default(0);
            $table->date('info_date')->default(null);//TODO
            $table->enum('status', ['1', '0']);
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['station_id', 'info_date', 'fuel_type_id']);
        });

        Schema::create('stations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100);
            $table->string('location', 255);
            $table->string('about', 255)->nullable();
            $table->string('image', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('user_permissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('permission');
            $table->timestamps();

            $table->unique(['user_id', 'permission']);
        });

        Schema::create('user_vehicles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('vehicle_id')->index('user_vehicles_vehicle_id_foreign');
            $table->string('vehicle_qr_code', 50)->index('user_vehicles_vehicle_qr_code_foreign');
            $table->timestamp('link_date')->useCurrent();

            $table->unique(['user_id', 'vehicle_qr_code']);
        });

        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('image', 255)->nullable();
            $table->string('name', 50);
            $table->string('phone_number', 20)->unique();
            $table->string('email', 100)->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('is_active')->default(false);
            $table->timestamp('last_login')->nullable();
            $table->rememberToken();
            $table->dateTime('account_expires_at')->nullable();
            $table->dateTime('deleted_at')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('role_id')->default(1)->index('users_role_id_foreign');
            $table->unsignedBigInteger('station_id')->nullable()->index('users_station_id_foreign');
        });

        Schema::create('vehicles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('qr_code', 50)->default('None')->unique();
            $table->string('owner_name', 50);
            $table->string('type', 50);
            $table->string('engine_number', 50);
            $table->string('plate_number', 15)->unique();
            $table->string('owner_phone', 20);
            $table->year('model_year')->nullable();
            $table->string('color', 30)->nullable();
            $table->timestamp('last_refuel_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unsignedBigInteger('fuel_type_id')->default(1)->index('vehicles_fuel_type_id_foreign');
        });

        Schema::create('verifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->enum('type', ['email', 'phone'])->comment('نوع التحقق');
            $table->string('identifier')->comment('البريد أو رقم الهاتف');
            $table->string('code', 20)->nullable()->comment('رمز OTP إن وُجد');
            $table->string('token')->nullable()->comment('رمز تحقق للبريد');
            $table->enum('channel', ['sms', 'email'])->default('sms')->comment('وسيلة التحقق');
            $table->unsignedTinyInteger('attempts')->default(0)->comment('عدد المحاولات');
            $table->timestamp('verified_at')->nullable()->comment('وقت التحقق');
            $table->timestamp('expires_at')->comment('انتهاء صلاحية الرمز');
            $table->string('ip_address', 45)->nullable()->comment('عنوان IP للطلب');
            $table->string('user_agent', 255)->nullable()->comment('معلومات الجهاز أو المتصفح');
            $table->timestamps();

            $table->index(['identifier', 'type']);
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('cascade')->onDelete('set null');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->foreign(['fuel_type_id'])->references(['id'])->on('fuel_types')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['period_id'])->references(['id'])->on('periods')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['station_daily_info_id'])->references(['id'])->on('station_daily_infos')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['station_id'])->references(['id'])->on('stations')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['vehicle_id'])->references(['id'])->on('vehicles')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['vehicle_qr_code'])->references(['qr_code'])->on('vehicles')->onUpdate('restrict')->onDelete('restrict');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('pricing_histories', function (Blueprint $table) {
            $table->foreign(['fuel_type_id'])->references(['id'])->on('fuel_types')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['setter_id'])->references(['id'])->on('users')->onUpdate('cascade')->onDelete('set null');
        });

        Schema::table('role_permissions', function (Blueprint $table) {
            $table->foreign(['role_id'])->references(['id'])->on('roles')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('station_daily_infos', function (Blueprint $table) {
            $table->foreign(['fuel_type_id'])->references(['id'])->on('fuel_types')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['station_id'])->references(['id'])->on('stations')->onUpdate('cascade')->onDelete('restrict');
        });

        Schema::table('user_permissions', function (Blueprint $table) {
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('user_vehicles', function (Blueprint $table) {
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['vehicle_id'])->references(['id'])->on('vehicles')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['vehicle_qr_code'])->references(['qr_code'])->on('vehicles')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign(['role_id'])->references(['id'])->on('roles')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['station_id'])->references(['id'])->on('stations')->onUpdate('restrict')->onDelete('restrict');
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->foreign(['fuel_type_id'])->references(['id'])->on('fuel_types')->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {  Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
        
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropForeign('vehicles_fuel_type_id_foreign');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('users_role_id_foreign');
            $table->dropForeign('users_station_id_foreign');
        });

        Schema::table('user_vehicles', function (Blueprint $table) {
            $table->dropForeign('user_vehicles_user_id_foreign');
            $table->dropForeign('user_vehicles_vehicle_id_foreign');
            $table->dropForeign('user_vehicles_vehicle_qr_code_foreign');
        });

        Schema::table('user_permissions', function (Blueprint $table) {
            $table->dropForeign('user_permissions_user_id_foreign');
        });

        Schema::table('station_daily_infos', function (Blueprint $table) {
            $table->dropForeign('station_daily_infos_fuel_type_id_foreign');
            $table->dropForeign('station_daily_infos_station_id_foreign');
        });

        Schema::table('role_permissions', function (Blueprint $table) {
            $table->dropForeign('role_permissions_role_id_foreign');
        });

        Schema::table('pricing_histories', function (Blueprint $table) {
            $table->dropForeign('pricing_histories_fuel_type_id_foreign');
            $table->dropForeign('pricing_histories_setter_id_foreign');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropForeign('notifications_user_id_foreign');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign('bookings_fuel_type_id_foreign');
            $table->dropForeign('bookings_period_id_foreign');
            $table->dropForeign('bookings_station_daily_info_id_foreign');
            $table->dropForeign('bookings_station_id_foreign');
            $table->dropForeign('bookings_user_id_foreign');
            $table->dropForeign('bookings_vehicle_id_foreign');
            $table->dropForeign('bookings_vehicle_qr_code_foreign');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropForeign('audit_logs_user_id_foreign');
        });

        Schema::dropIfExists('verifications');

        Schema::dropIfExists('vehicles');

        Schema::dropIfExists('users');

        Schema::dropIfExists('user_vehicles');

        Schema::dropIfExists('user_permissions');

        Schema::dropIfExists('stations');

        Schema::dropIfExists('station_daily_infos');

        Schema::dropIfExists('roles');

        Schema::dropIfExists('role_permissions');

        Schema::dropIfExists('pricing_histories');

        Schema::dropIfExists('personal_access_tokens');

        Schema::dropIfExists('permissions');

        Schema::dropIfExists('periods');

        Schema::dropIfExists('password_reset_requests');

        Schema::dropIfExists('notifications');

        Schema::dropIfExists('fuel_types');

        Schema::dropIfExists('bookings');

        Schema::dropIfExists('audit_logs');
    }
};

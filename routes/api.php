<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{ChangePasswordController, RegisterController, LoginController, ResetPasswordController, LogoutController, ManageRolesAndPermissionController, RoleController,  UserRoleAndPermissionsController};
use App\Http\Controllers\Booking\{BookingController, BookingHistoryController, CancelBookingController, MakeBookingController};
use App\Http\Controllers\Refueling\VehicleRefuelingController;
use App\Http\Controllers\Report\{BookingReportController, ReportController, StationDailyInfoReportController,};
use App\Http\Controllers\Shared\{FuelTypeController, PeriodController};
use App\Http\Controllers\Station\{StationDailyInfoManegerController, StationsManegerController, StationsViewerController};
use App\Http\Controllers\TestConnection\TestConnectionController;
use App\Http\Controllers\Vehicle\{VehicleViewerController, VehicleLinkController, VehicleManegerController, VehicleUnlinkController};
use App\Models\User;




Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('/check-permission', function () {
        $user = User::find(1); // يمكنك تغيير الرقم حسب المستخدم
      return response()->json([
    'is_admin' => $user->hasRole('admin'),
]);

    });
    // Public Auth Routes
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('register', [RegisterController::class, 'register']);
        Route::post('login', [LoginController::class, 'login']);
        Route::get('password/reset', [ResetPasswordController::class, 'reset']);
    });

    //  Test Routes
    Route::prefix('test')->name('test.')->group(function () {
        Route::get('test1', fn() => "MY test Route")->name('test1');
        Route::get('/', [TestConnectionController::class, 't']);
        Route::get('j', [TestConnectionController::class, 'j'])->name('j');
        Route::get('j1', [TestConnectionController::class, 'j1'])->name('j1');
        Route::get('j2', [TestConnectionController::class, 'j2'])->name('j2');
        Route::get('connection', [TestConnectionController::class, 'testConnection'])->name('connection');
    });

    //  Authenticated Routes
    Route::middleware('auth:sanctum')->group(function () {

        Route::get('user', fn(Request $request) => new \App\Http\Resources\Auth\UserResource($request->user()->load('role')))
            ->name('user.profile');

        Route::post('password/change', [ChangePasswordController::class, 'change']);

        Route::post('auth/logout', [LogoutController::class, 'logout'])->name('auth.logout');

        // User Roles & Permissions
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('getMyRole', [UserRoleAndPermissionsController::class, 'getMyRole']);
            Route::get('getMyRoleAndPermissions', [UserRoleAndPermissionsController::class, 'getMyRoleAndPermissions']);

            Route::post('assignRolePermissions', [ManageRolesAndPermissionController::class, 'assignRolePermissions']);

            Route::post('assignPermissionForUser', [ManageRolesAndPermissionController::class, 'assignPermissionForUser']);
        });

        // Roles
        Route::prefix('roles')->name('roles.')->group(function () {
            Route::get('/', [RoleController::class, 'index']);
            Route::post('/', [RoleController::class, 'store']);
            Route::get('{role}', [RoleController::class, 'show']);
            Route::put('{role}', [RoleController::class, 'update']);
            Route::delete('{role}', [RoleController::class, 'destroy']);
            Route::post('{role}/permissions', [RoleController::class, 'assignRolePermission'])->name('assign-permission');
            Route::delete('{role}/permissions/{permission}', [RoleController::class, 'revokeRolePermission'])->name('revoke-permission');
        });

        // Vehicles
        Route::prefix('vehicles')->name('vehicles.')->group(function () {
            Route::post('link', [VehicleLinkController::class, 'link']);
            Route::post('unlink', [VehicleUnlinkController::class, 'unlink']);
            Route::get('getUserVehiclesWithDetails', [VehicleViewerController::class, 'getUserVehiclesWithDetails'])->name('user-vehicles-with-details');
            Route::get('getUserVehiclesDropdown', [VehicleViewerController::class, 'getUserVehiclesDropdown'])->name('user-vehicles-dropdown');
            Route::post('new', [VehicleManegerController::class, 'store']);
            Route::put('{id}', [VehicleManegerController::class, 'update']);
            Route::delete('{id}', [VehicleManegerController::class, 'destroy']);
        });

        //  Stations
        Route::prefix('stations')->name('stations.')->group(function () {
            Route::get('dropdown', [StationsViewerController::class, 'indexForDropdown']);
            Route::get('showAll', [StationsManegerController::class, 'index']);
            Route::get('show/{id}', [StationsManegerController::class, 'show']);
            Route::post('addNew', [StationsManegerController::class, 'store']);
            Route::match(['post', 'put', 'patch'], 'update/{id}', [StationsManegerController::class, 'update']);
            Route::delete('Delete/{id}', [StationsManegerController::class, 'destroy']);
        });

        //  Daily Station Info
        Route::prefix('station-daily-infos')->name('station-daily-infos.')->group(function () {
            Route::get('getAllStationsDailyInfoForDate', [StationsViewerController::class, 'getAllStationsDailyInfoForDate']);
            Route::get('StationsDailyInfoForUser', [StationsViewerController::class, 'StationsDailyInfoForUser']);

            Route::get('showAll', [StationDailyInfoManegerController::class, 'index']);
            Route::get('show/{id}', [StationDailyInfoManegerController::class, 'show']);
            Route::post('addNew', [StationDailyInfoManegerController::class, 'store']);
            Route::match(['put', 'patch'], 'update/{id}', [StationDailyInfoManegerController::class, 'update']);
            Route::delete('Delete/{id}', [StationDailyInfoManegerController::class, 'destroy']);
        });



        // Bookings
        Route::prefix('booking')->name('bookings.')->group(function () {
            Route::post('make', MakeBookingController::class)->name('make');
            Route::post('cancel', CancelBookingController::class)->name('cancel');
            Route::get('history', [BookingHistoryController::class, 'index'])->name('booking_history.index');
            Route::get('history/{id}', [BookingHistoryController::class, 'show'])->name('booking_history.show');
            Route::get('/', [BookingController::class, 'index']);
            Route::post('/', [BookingController::class, 'store']);
            Route::get('{booking}', [BookingController::class, 'show']);
            Route::put('{booking}', [BookingController::class, 'update']);
            Route::delete('{booking}', [BookingController::class, 'destroy']);
        });

        // Refueling
        Route::prefix('refueling')->name('refueling.')->group(function () {
            Route::post('refuel', [VehicleRefuelingController::class, 'vehicleRefueling']);
            Route::post('getVehicleInfoByQr', [VehicleRefuelingController::class, 'getVehicleInfoByQr']);
        });

        // Reports
        Route::prefix('reporting')->name('reporting.')->group(function () {
            Route::get('station-daily', [StationDailyInfoReportController::class, 'getStationDailyInfoReports']);
            Route::get('station', [ReportController::class, 'generateStationPdfReport']);
            Route::get('station2', [ReportController::class, 'generateStationExcelReport']);
            Route::match(['get', 'post'], 'bookings', BookingReportController::class)->middleware('auth:sanctum');
        });

        // Periods
        Route::prefix('periods')->name('periods.')->group(function () {
            Route::get('Dropdown', [PeriodController::class, 'periodsDropdown']);
            Route::get('/', [PeriodController::class, 'index']);

            Route::post('/', [PeriodController::class, 'store']);
            Route::get('{period}', [PeriodController::class, 'show']);
            Route::put('{period}', [PeriodController::class, 'update']);
            Route::delete('{period}', [PeriodController::class, 'destroy']);
        });

        // Fuel Types
        Route::prefix('fuel-types')->name('fuel-types.')->group(function () {
            Route::get('/', [FuelTypeController::class, 'index']);
            Route::post('/', [FuelTypeController::class, 'store']);
            Route::get('{fuelType}', [FuelTypeController::class, 'show']);
            Route::put('{fuelType}', [FuelTypeController::class, 'update']);
            Route::delete('{fuelType}', [FuelTypeController::class, 'destroy']);
        });
    });
});

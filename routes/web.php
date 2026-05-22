<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\SparePartController;
use App\Http\Controllers\OilChangeController;
use App\Http\Controllers\CarWashController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\OilStockController;
use App\Http\Controllers\SparePartCategoryController;
use App\Http\Controllers\CostCenterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverReportController;

// تقارير الصيانة
use App\Http\Controllers\Reports\MaintenanceReportController;
// تقارير قطع الغيار
use App\Http\Controllers\Reports\SparePartsReportController;

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.perform')
    ->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/force-password', [AuthController::class, 'forcePassword'])
    ->name('password.force');

Route::post('/force-password', [AuthController::class, 'forcePasswordUpdate'])
    ->name('password.force.update');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('role:admin,supervisor,employee');

    /*
    |--------------------------------------------------------------------------
    | ⭐ الغياب
    |--------------------------------------------------------------------------
    */
    Route::get('/attendance/dashboard', [\App\Http\Controllers\AttendanceDashboardController::class, 'index'])
        ->name('attendance.dashboard')
        ->middleware('role:admin,supervisor,employee');

    /*
    |--------------------------------------------------------------------------
    | Main Modules
    |--------------------------------------------------------------------------
    */
    Route::resource('drivers', DriverController::class)
        ->middleware('role:admin,supervisor,employee');

    Route::resource('vehicles', VehicleController::class)
        ->middleware('role:admin,supervisor,employee');

    /*
    |--------------------------------------------------------------------------
    | ⭐ استيراد المركبات
    |--------------------------------------------------------------------------
    */
    Route::post('/vehicles/import', [VehicleController::class, 'import'])
        ->name('vehicles.import')
        ->middleware('role:admin,supervisor,employee');

    /*
    |--------------------------------------------------------------------------
    | ⭐ استيراد السائقين
    |--------------------------------------------------------------------------
    */
    Route::post('/drivers/import', [DriverController::class, 'import'])
        ->name('drivers.import')
        ->middleware('role:admin,supervisor,employee');

    /*
    |--------------------------------------------------------------------------
    | باقي الموديولات
    |--------------------------------------------------------------------------
    */
    Route::resource('maintenances', MaintenanceController::class)
        ->middleware('role:admin,supervisor');

    Route::resource('spare_parts', SparePartController::class)
        ->middleware('role:admin,supervisor');

    Route::resource('oil_changes', OilChangeController::class)
        ->middleware('role:admin,supervisor');

    Route::resource('car_washes', CarWashController::class)
        ->middleware('role:admin,supervisor');

    Route::resource('users', UserController::class)
        ->middleware('role:admin');

    Route::resource('cost_centers', CostCenterController::class)
        ->middleware('role:admin,supervisor');

    /*
    |--------------------------------------------------------------------------
    | Delete Confirmation Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/users/{user}/confirm-delete', [UserController::class, 'confirmDelete'])
        ->name('users.confirm-delete')
        ->middleware('role:admin');

    Route::get('/vehicles/{vehicle}/confirm-delete', [VehicleController::class, 'confirmDelete'])
        ->name('vehicles.confirm-delete')
        ->middleware('role:admin,supervisor');

    Route::get('/drivers/{driver}/confirm-delete', [DriverController::class, 'confirmDelete'])
        ->name('drivers.confirm-delete')
        ->middleware('role:admin,supervisor');

    Route::get('/spare_parts/{sparePart}/confirm-delete', [SparePartController::class, 'confirmDelete'])
        ->name('spare_parts.confirm-delete')
        ->middleware('role:admin,supervisor');

    Route::get('/oil_changes/{oilChange}/confirm-delete', [OilChangeController::class, 'confirmDelete'])
        ->name('oil_changes.confirm-delete')
        ->middleware('role:admin,supervisor');

    Route::get('/maintenances/{maintenance}/confirm-delete', [MaintenanceController::class, 'confirmDelete'])
        ->name('maintenances.confirm-delete')
        ->middleware('role:admin,supervisor');

    Route::get('/car_washes/{carWash}/confirm-delete', [CarWashController::class, 'confirmDelete'])
        ->name('car_washes.confirm-delete')
        ->middleware('role:admin,supervisor');

    Route::get('/cost_centers/{costCenter}/confirm-delete', [CostCenterController::class, 'confirmDelete'])
        ->name('cost_centers.confirm-delete')
        ->middleware('role:admin,supervisor');

    /*
    |--------------------------------------------------------------------------
    | Car Wash Duplicate
    |--------------------------------------------------------------------------
    */
    Route::get('/car_washes/{id}/duplicate', [CarWashController::class, 'duplicate'])
        ->name('car_washes.duplicate')
        ->middleware('role:admin,supervisor');

    /*
    |--------------------------------------------------------------------------
    | Spare Part Categories
    |--------------------------------------------------------------------------
    */
    Route::get('/categories', [SparePartCategoryController::class, 'index'])
        ->name('categories.index')
        ->middleware('role:admin,supervisor');

    Route::post('/categories', [SparePartCategoryController::class, 'store'])
        ->name('categories.store')
        ->middleware('role:admin,supervisor');

    Route::put('/categories/{category}', [SparePartCategoryController::class, 'update'])
        ->name('categories.update')
        ->middleware('role:admin,supervisor');

    Route::post('/categories/ajax', [SparePartCategoryController::class, 'ajaxStore'])
        ->name('categories.ajax.store')
        ->middleware('role:admin,supervisor');

    Route::delete('/categories/{category}', [SparePartCategoryController::class, 'destroy'])
        ->name('categories.destroy')
        ->middleware('role:admin,supervisor');

    /*
    |--------------------------------------------------------------------------
    | Maintenance Print Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/maintenances/{maintenance}/print', [MaintenanceController::class, 'print'])
        ->name('maintenances.print')
        ->middleware('role:admin,supervisor,employee');

    Route::get('/maintenances/{maintenance}/pdf-view', [MaintenanceController::class, 'print'])
        ->name('maintenances.pdf.view')
        ->middleware('role:admin,supervisor,employee');

    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index')
        ->middleware('role:admin,supervisor,employee');

    Route::get('/reports/maintenance', [MaintenanceReportController::class, 'index'])
        ->name('reports.maintenance')
        ->middleware('role:admin,supervisor,employee');

    Route::get('/reports/maintenance/print', [MaintenanceReportController::class, 'print'])
        ->name('reports.maintenance.print')
        ->middleware('role:admin,supervisor,employee');

    Route::get('/reports/maintenance/export', [MaintenanceReportController::class, 'exportExcel'])
        ->name('reports.maintenance.export')
        ->middleware('role:admin,supervisor,employee');

    Route::get('/reports/spare-parts', [SparePartsReportController::class, 'index'])
        ->name('reports.spare_parts')
        ->middleware('role:admin,supervisor,employee');

    Route::get('/reports/spare-parts/print', [SparePartsReportController::class, 'print'])
        ->name('reports.spare_parts.print')
        ->middleware('role:admin,supervisor,employee');

    Route::get('/reports/spare-parts/excel', [SparePartsReportController::class, 'excel'])
        ->name('reports.spare_parts.excel')
        ->middleware('role:admin,supervisor,employee');

    Route::get('/reports/vehicles', [ReportController::class, 'vehicles'])
        ->name('reports.vehicles')
        ->middleware('role:admin,supervisor,employee');

    Route::get('/reports/drivers', [ReportController::class, 'drivers'])
        ->name('reports.drivers')
        ->middleware('role:admin,supervisor,employee');

    /*
    |--------------------------------------------------------------------------
    | 🔥 تقرير تغيير الزيت
    |--------------------------------------------------------------------------
    */
    Route::get('/reports/oil-changes', [ReportController::class, 'oilChanges'])
        ->name('reports.oil_changes')
        ->middleware('role:admin,supervisor,employee');

    Route::get('/reports/car-washes', [ReportController::class, 'carWashes'])
        ->name('reports.car_washes')
        ->middleware('role:admin,supervisor,employee');

    Route::get('/reports/users', [ReportController::class, 'users'])
        ->name('reports.users')
        ->middleware('role:admin');

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    */
    Route::get('/settings', [SettingController::class, 'index'])
        ->name('settings.index')
        ->middleware('role:admin');

    /*
    |--------------------------------------------------------------------------
    | Oil Change Settings
    |--------------------------------------------------------------------------
    */
    Route::get('/oil-changes/settings', [OilChangeController::class, 'settings'])
        ->name('oil_changes.settings')
        ->middleware('role:admin,supervisor');

    Route::post('/oil-types', [OilChangeController::class, 'oilTypeStore'])
        ->name('oil_types.store')
        ->middleware('role:admin,supervisor');

    Route::put('/oil-types/{oilType}', [OilChangeController::class, 'oilTypeUpdate'])
        ->name('oil_types.update')
        ->middleware('role:admin,supervisor');

    Route::delete('/oil-types/{oilType}', [OilChangeController::class, 'oilTypeDestroy'])
        ->name('oil_types.destroy')
        ->middleware('role:admin,supervisor');

    /*
    |--------------------------------------------------------------------------
    | Oil Stock CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/oil-stock', [OilStockController::class, 'store'])
        ->name('oil_stock.store')
        ->middleware('role:admin,supervisor');

    Route::put('/oil-stock/{id}', [OilStockController::class, 'update'])
        ->name('oil_stock.update')
        ->middleware('role:admin,supervisor');

    Route::delete('/oil-stock/{id}', [OilStockController::class, 'destroy'])
        ->name('oil_stock.destroy')
        ->middleware('role:admin,supervisor');

    /*
    |--------------------------------------------------------------------------
    | Oil Reports
    |--------------------------------------------------------------------------
    */
    Route::prefix('reports/oil')->middleware('role:admin,supervisor')->group(function () {

        Route::get('/', [ReportController::class, 'oilChanges'])
            ->name('reports.oil.index');

        Route::get('/print', [ReportController::class, 'printOilReport'])
            ->name('reports.oil.print');

        Route::get('/export', [ReportController::class, 'exportOilReport'])
            ->name('reports.oil.export');
    });

    /*
    |--------------------------------------------------------------------------
    | Vehicle Reports
    |--------------------------------------------------------------------------
    */
    Route::prefix('reports/vehicles')->middleware('role:admin,supervisor')->group(function () {

        Route::get('/', [ReportController::class, 'vehiclesReport'])
            ->name('reports.vehicles');

        Route::get('/print', [ReportController::class, 'printVehiclesReport'])
            ->name('reports.vehicles.print');

        Route::get('/export', [ReportController::class, 'exportVehiclesReport'])
            ->name('reports.vehicles.export');
    });

    /*
    |--------------------------------------------------------------------------
    | Driver Reports
    |--------------------------------------------------------------------------
    */
    Route::prefix('reports/drivers')->middleware('role:admin,supervisor')->group(function () {

        Route::get('/', [DriverReportController::class, 'index'])
            ->name('drivers.report');

        Route::get('/print', [DriverReportController::class, 'print'])
            ->name('drivers.report.print');

        Route::get('/export', [DriverReportController::class, 'export'])
            ->name('drivers.report.export');
    });

    /*
    |--------------------------------------------------------------------------
    | System Settings
    |--------------------------------------------------------------------------
    */
    Route::prefix('settings')->middleware('auth')->group(function () {

        Route::get('/', function () {
            return view('settings.index');
        })->name('settings.index');

        Route::get('/password', function () {
            return view('settings.password');
        })->name('settings.password');

        Route::post('/password/update', [\App\Http\Controllers\SettingsController::class, 'updatePassword'])
            ->name('settings.password.update');

        Route::get('/backup/database', [\App\Http\Controllers\SettingsController::class, 'backupDatabase'])
            ->middleware('role:admin')
            ->name('settings.backup.database');
    });

}); // ← إغلاق مجموعة auth

/*
|--------------------------------------------------------------------------
| 🔥 تحميل web2.php خارج الـ group
|--------------------------------------------------------------------------
*/
require __DIR__.'/web2.php';

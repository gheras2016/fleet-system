<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\AttendanceDashboardController;
use App\Http\Controllers\TripReportController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\MemoController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\VehicleController;

/*
|--------------------------------------------------------------------------
| 🔥 استعلام الباصات — متاح للجميع
|--------------------------------------------------------------------------
*/
Route::get('/students/vehicles-report', [StudentController::class, 'vehiclesReport'])
    ->name('students.vehiclesReport');


/*
|--------------------------------------------------------------------------
| 🔐 راوتات مشتركة بين (admin + supervisor + employee)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,supervisor,employee'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ⭐ حذف المرفقات العامة
    |--------------------------------------------------------------------------
    */
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])
        ->name('documents.destroy');

    /*
    |--------------------------------------------------------------------------
    | ⭐ زر الطباعة (يجب أن يكون قبل resource)
    |--------------------------------------------------------------------------
    */
    Route::get('/students/print', [StudentController::class, 'print'])
        ->name('students.print');

    /*
    |--------------------------------------------------------------------------
    | ⭐ الطلاب
    |--------------------------------------------------------------------------
    */
    Route::resource('students', StudentController::class);

    /*
    |--------------------------------------------------------------------------
    | ⭐ المشرفين
    |--------------------------------------------------------------------------
    */
    Route::resource('supervisors', SupervisorController::class);

    Route::delete('/supervisors/document/{id}', [SupervisorController::class, 'deleteDocument'])
        ->name('supervisors.deleteDocument');

    /*
    |--------------------------------------------------------------------------
    | ⭐ المحاضر
    |--------------------------------------------------------------------------
    */
    Route::resource('memos', MemoController::class);

    /*
    |--------------------------------------------------------------------------
    | ⭐ الغياب
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard/attendance', [AttendanceDashboardController::class, 'index'])
        ->name('attendance.dashboard')
        ->middleware('role:admin,supervisor,employee');

    Route::post('/attendance/mark', [AttendanceDashboardController::class, 'mark'])
        ->name('attendance.mark');

    Route::get('/attendance/bus', [AttendanceDashboardController::class, 'bus'])
        ->name('attendance.bus');

    Route::get('/attendance/print/options', [AttendanceDashboardController::class, 'printOptions'])
        ->name('attendance.print.options');

    Route::get('/attendance/print/view', [AttendanceDashboardController::class, 'printView'])
        ->name('attendance.print.view');

    Route::get('/attendance/print/raw', [AttendanceDashboardController::class, 'printRaw'])
        ->name('attendance.print.raw');

    Route::get('/attendance/export', [AttendanceDashboardController::class, 'exportExcel'])
        ->name('attendance.export');

    /*
    |--------------------------------------------------------------------------
    | ⭐ الرحلات
    |--------------------------------------------------------------------------
    */
    Route::resource('trips', TripController::class);

    Route::post('/trips/{trip}/add-vehicle', [TripController::class, 'addVehicle'])
        ->name('trips.addVehicle');

    Route::post('/trips/{trip}/add-supervisor', [TripController::class, 'addSupervisor'])
        ->name('trips.addSupervisor');

    Route::post('/trips/{trip}/add-student', [TripController::class, 'addStudent'])
        ->name('trips.addStudent');

    Route::post('/trips/{trip}/complete', [TripController::class, 'complete'])
        ->name('trips.complete');
});


/*
|--------------------------------------------------------------------------
| ⭐ الإعدادات (مفتوحة لكل الأدوار)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings.index');

    Route::get('/settings/password', [SettingsController::class, 'password'])
        ->name('settings.password');

    Route::post('/settings/password', [SettingsController::class, 'updatePassword'])
        ->name('settings.password.update');
});


/*
|--------------------------------------------------------------------------
| ⭐ النسخ الاحتياطي (للأدمن فقط)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

Route::get('/settings/backup/database', [SettingsController::class, 'backupDatabase'])
        ->name('settings.backup.database');
});


/*
|--------------------------------------------------------------------------
| 🔐 راوتات خاصة بالأدمن فقط (admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ⭐ استيراد الطلاب (POST فقط — بدون صفحة)
    |--------------------------------------------------------------------------
    */
    Route::post('/students/import', [StudentController::class, 'import'])
        ->name('students.import');

    /*
    |--------------------------------------------------------------------------
    | ⭐ السائقين + المركبات
    |--------------------------------------------------------------------------
    */
    Route::resource('drivers', DriverController::class);
    Route::resource('vehicles', VehicleController::class);

    /*
    |--------------------------------------------------------------------------
    | ⭐ استيراد المركبات
    |--------------------------------------------------------------------------
    */
    Route::get('/vehicles/import', [VehicleController::class, 'importPage'])
        ->name('vehicles.import.page');

    Route::post('/vehicles/import', [VehicleController::class, 'import'])
        ->name('vehicles.import');

    /*
    |--------------------------------------------------------------------------
    | ⭐ مرفقات المركبات
    |--------------------------------------------------------------------------
    */
    Route::get('vehicles/{vehicle}/documents/create', [DocumentController::class, 'createForVehicle'])
        ->name('vehicles.documents.create');

    Route::post('vehicles/{vehicle}/documents', [DocumentController::class, 'storeForVehicle'])
        ->name('vehicles.documents.store');

    /*
    |--------------------------------------------------------------------------
    | ⭐ مرفقات السائقين
    |--------------------------------------------------------------------------
    */
    Route::get('drivers/{driver}/documents/create', [DocumentController::class, 'createForDriver'])
        ->name('drivers.documents.create');

    Route::post('drivers/{driver}/documents', [DocumentController::class, 'storeForDriver'])
        ->name('drivers.documents.store');

    /*
    |--------------------------------------------------------------------------
    | ⭐ الفصول
    |--------------------------------------------------------------------------
    */
    Route::resource('classrooms', ClassroomController::class);

    /*
    |--------------------------------------------------------------------------
    | ⭐ تقارير الرحلات
    |--------------------------------------------------------------------------
    */
    Route::get('/reports/trips', function () {
        return view('trips.reports.home');
    })->name('reports.trips.home');

    Route::get('/reports/overtime', [TripReportController::class, 'overtime'])
        ->name('reports.overtime');

    Route::get('/reports/daily', [TripReportController::class, 'daily'])
        ->name('reports.daily');

    Route::get('/reports/weekly', [TripReportController::class, 'weekly'])
        ->name('reports.weekly');

    Route::get('/reports/monthly', [TripReportController::class, 'monthly'])
        ->name('reports.monthly');

    Route::get('/reports/driver-overtime', [TripReportController::class, 'driverMonthlyOvertime'])
        ->name('reports.driver.overtime');

    /*
    |--------------------------------------------------------------------------
    | ⭐ تقارير الرحلات (طباعة)
    |--------------------------------------------------------------------------
    */
    Route::get('/trips/overtime/print', [TripReportController::class, 'printOvertime'])
        ->name('trips.overtime.print');

    Route::get('/trips/daily/print', [TripReportController::class, 'printDaily'])
        ->name('trips.daily.print');

    Route::get('/trips/weekly/print', [TripReportController::class, 'printWeekly'])
        ->name('trips.weekly.print');

    Route::get('/trips/monthly/print', [TripReportController::class, 'printMonthly'])
        ->name('trips.monthly.print');

    Route::get('/reports/driver-overtime/print', [TripReportController::class, 'printDriverMonthlyOvertime'])
        ->name('reports.driver.overtime.print');
});

<?php

use App\Http\Controllers\{AuthController, AttendanceController, PayrollController, PortalController};
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Khu vực Nhân viên (Thành viên 1)
Route::middleware(['auth', 'role:employee,admin'])->prefix('portal')->name('portal.')->group(function () {
    Route::get('/', [PortalController::class, 'index'])->name('index');
    Route::get('/payslip/pdf', [PortalController::class, 'exportPdf'])->name('payslip.pdf');
});

// Khu vực Admin (Thành viên 2)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/calendar', [AttendanceController::class, 'calendar'])->name('calendar');
    Route::put('/timesheets/{id}', [AttendanceController::class, 'manualUpdate'])->name('timesheets.update');

    Route::get('/reports', [PayrollController::class, 'reports'])->name('reports');
    Route::post('/periods/{id}/close', [PayrollController::class, 'closePeriod'])->name('periods.close');
    Route::get('/reports/excel', [PayrollController::class, 'exportExcel'])->name('reports.excel');
});

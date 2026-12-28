<?php

use App\Http\Controllers\Api\{PayrollApiController, TimeLogApiController};
use Illuminate\Support\Facades\Route;

Route::post('/time-logs', [TimeLogApiController::class, 'store']);
Route::middleware('auth:sanctum')->get('/my-payslip', [PayrollApiController::class, 'myPayslip']);

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AttendanceSyncService;
use Illuminate\Http\Request;

class TimeLogApiController extends Controller
{
    public function __construct(private AttendanceSyncService $syncService) {}

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'log_type' => 'required|in:check_in,check_out',
            'logged_at' => 'nullable|date',
        ]);

        $log = $this->syncService->recordRawLog($data['employee_id'], $data['log_type'], $data['logged_at'] ?? null);
        return response()->json(['status' => 'success', 'data' => $log], 201);
    }
}

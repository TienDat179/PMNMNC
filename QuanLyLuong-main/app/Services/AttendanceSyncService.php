<?php

namespace App\Services;

use App\Models\{TimeLog, Timesheet};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceSyncService
{
    public function recordRawLog(int $employeeId, string $logType, ?string $loggedAt = null): TimeLog
    {
        return TimeLog::create([
            'employee_id' => $employeeId,
            'log_type' => $logType,
            'logged_at' => $loggedAt ? Carbon::parse($loggedAt) : now(),
        ]);
    }

    public function manualCorrect(int $timesheetId, array $data): Timesheet
    {
        return DB::transaction(function () use ($timesheetId, $data) {
            $timesheet = Timesheet::findOrFail($timesheetId);
            $hours = 0;

            if (!empty($data['check_in']) && !empty($data['check_out'])) {
                $in = Carbon::parse($data['check_in']);
                $out = Carbon::parse($data['check_out']);
                $hours = max(0, round($in->diffInMinutes($out) / 60 - 1, 2)); // Trừ 1h nghỉ trưa
            }

            $timesheet->update([
                'check_in' => $data['check_in'] ?? null,
                'check_out' => $data['check_out'] ?? null,
                'actual_work_hours' => $hours,
                'status' => $data['status'],
                'note' => $data['note'] ?? 'Admin chỉnh sửa thủ công',
            ]);

            return $timesheet;
        });
    }
}

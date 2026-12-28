<?php

namespace App\Http\Controllers;

use App\Models\Timesheet;
use App\Services\AttendanceSyncService;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct(private AttendanceSyncService $syncService) {}

    public function calendar()
    {
        $timesheets = Timesheet::with('employee')->orderByDesc('date')->paginate(15);
        return view('modules.calendar', compact('timesheets'));
    }

    public function manualUpdate(Request $request, int $id)
    {
        $validated = $request->validate([
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,late,absent',
            'note' => 'nullable|string|max:255',
        ]);

        $this->syncService->manualCorrect($id, $validated);
        return back()->with('success', 'Đã cập nhật giờ chấm công thủ công.');
    }
}

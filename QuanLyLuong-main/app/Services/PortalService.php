<?php

namespace App\Services;

use App\Models\{Employee, Payroll};

class PortalService
{
    // Bảo mật: Chỉ trả về phiếu lương có kỳ lương đã chốt (locked/paid)
    public function getLatestLockedPayslip(Employee $employee): ?Payroll
    {
        return Payroll::with(['period', 'template', 'employee'])
            ->where('employee_id', $employee->id)
            ->whereHas('period', fn($q) => $q->whereIn('status', ['locked', 'paid']))
            ->latest('id')
            ->first();
    }

    public function getAttendanceHistory(Employee $employee, int $limit = 30)
    {
        return $employee->timesheets()->orderByDesc('date')->limit($limit)->get();
    }
}

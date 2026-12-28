<?php

namespace App\Http\Controllers;

use App\Models\{Payroll, PayrollPeriod};
use App\Services\DynamicPayrollEngineService;

class PayrollController extends Controller
{
    public function __construct(private DynamicPayrollEngineService $payrollEngine) {}

    public function reports()
    {
        $payrolls = Payroll::with(['employee', 'period'])->latest()->get();
        $summary = [
            'total_gross' => $payrolls->sum('total_gross'),
            'total_deduction' => $payrolls->sum('total_tax') + $payrolls->sum('total_insurance'),
            'total_net' => $payrolls->sum('net_pay'),
        ];

        return view('modules.reports', compact('payrolls', 'summary'));
    }

    public function closePeriod(int $periodId)
    {
        $period = PayrollPeriod::findOrFail($periodId);
        $this->payrollEngine->executePayrollPeriod($period->id);
        $period->update(['status' => 'locked']);

        return back()->with('success', 'Đã chốt bảng lương kỳ ' . $period->month . '/' . $period->year);
    }

    // Thành viên 2 cài maatwebsite/excel để xuất file .xlsx tại đây
    public function exportExcel()
    {
        return response()->json(['message' => 'Sẵn sàng xuất báo cáo Excel quỹ lương.']);
    }
}

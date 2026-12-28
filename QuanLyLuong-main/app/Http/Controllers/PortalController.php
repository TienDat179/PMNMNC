<?php

namespace App\Http\Controllers;

use App\Services\PortalService;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function __construct(private PortalService $portalService) {}

    public function index(Request $request)
    {
        $employee = $request->user()->employee;
        $payslip = $employee ? $this->portalService->getLatestLockedPayslip($employee) : null;
        $timesheets = $employee ? $this->portalService->getAttendanceHistory($employee) : collect();

        return view('modules.portal', compact('employee', 'payslip', 'timesheets'));
    }

    // Thành viên 1 sẽ cài barryvdh/laravel-dompdf và thay thế logic trả về PDF tại đây
    public function exportPdf(Request $request)
    {
        $employee = $request->user()->employee;
        $payslip = $this->portalService->getLatestLockedPayslip($employee);
        abort_if(!$payslip, 404, 'Chưa có phiếu lương đã chốt.');

        return response()->json(['message' => 'Sẵn sàng xuất PDF cho phiếu lương #' . $payslip->id]);
    }
}

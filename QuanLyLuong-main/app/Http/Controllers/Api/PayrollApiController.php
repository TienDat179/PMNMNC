<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PortalService;
use Illuminate\Http\Request;

class PayrollApiController extends Controller
{
    public function __construct(private PortalService $portalService) {}

    public function myPayslip(Request $request)
    {
        $employee = $request->user()?->employee;
        if (!$employee) {
            return response()->json(['message' => 'Không tìm thấy hồ sơ nhân viên'], 404);
        }

        $payslip = $this->portalService->getLatestLockedPayslip($employee);
        return response()->json(['data' => $payslip]);
    }
}

<?php

namespace App\Services;

use App\Models\{Employee, Payroll, PayrollPeriod};
use Illuminate\Support\Facades\DB;

class DynamicPayrollEngineService
{
    public function calculateInsurance(float $gross): float
    {
        return round($gross * 0.105, 2); // BHXH 8% + BHYT 1.5% + BHTN 1%
    }

    public function calculateTax(float $gross, float $insurance): float
    {
        $taxable = $gross - $insurance - 11000000; // Giảm trừ gia cảnh bản thân
        return $taxable > 0 ? round($taxable * 0.05, 2) : 0;
    }

    public function executePayrollPeriod(int $periodId): void
    {
        $period = PayrollPeriod::findOrFail($periodId);
        if ($period->isLocked()) {
            throw new \RuntimeException('Kỳ lương đã chốt, không thể tính lại.');
        }

        $employees = Employee::with('salaryTemplate')->where('status', 'active')->get();

        DB::transaction(function () use ($employees, $period) {
            foreach ($employees as $emp) {
                $gross = (float) $emp->salaryTemplate->base_salary + (float) $emp->salaryTemplate->allowance;
                $insurance = $this->calculateInsurance($gross);
                $tax = $this->calculateTax($gross, $insurance);
                $net = $gross - $insurance - $tax;

                Payroll::updateOrCreate(
                    ['employee_id' => $emp->id, 'period_id' => $period->id],
                    [
                        'template_id' => $emp->salary_template_id,
                        'total_gross' => $gross,
                        'total_insurance' => $insurance,
                        'total_tax' => $tax,
                        'net_pay' => $net,
                    ]
                );
            }
        });
    }
}

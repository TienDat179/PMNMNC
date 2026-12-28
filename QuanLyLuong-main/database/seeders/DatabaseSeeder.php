<?php

namespace Database\Seeders;

use App\Models\{User, Employee, SalaryTemplate, PayrollPeriod, Timesheet};
use App\Services\DynamicPayrollEngineService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Mẫu lương
        $tplDev = SalaryTemplate::create([
            'name' => 'Kỹ sư Phần mềm',
            'base_salary' => 15000000,
            'allowance' => 2000000,
            'formula' => 'base + allowance',
        ]);

        // 2. Tài khoản Admin & Nhân viên mẫu
        $admin = User::create([
            'name' => 'Admin HR',
            'email' => 'admin@hrsaas.test',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        $empUser = User::create([
            'name' => 'Nhân viên mẫu',
            'email' => 'employee@hrsaas.test',
            'password' => Hash::make('123456'),
            'role' => 'employee',
        ]);

        $emp = Employee::create([
            'user_id' => $empUser->id,
            'salary_template_id' => $tplDev->id,
            'employee_code' => 'CB-001',
            'full_name' => 'Nguyễn Văn A',
            'status' => 'active',
        ]);

        // 3. Tạo dữ liệu chấm công mẫu (5 ngày gần nhất)
        for ($i = 1; $i <= 5; $i++) {
            Timesheet::create([
                'employee_id' => $emp->id,
                'date' => now()->subDays($i)->format('Y-m-d'),
                'check_in' => $i === 2 ? '08:30:00' : '08:00:00',
                'check_out' => '17:00:00',
                'actual_work_hours' => $i === 2 ? 7.5 : 8.0,
                'status' => $i === 2 ? 'late' : 'present',
            ]);
        }

        // 4. Tạo kỳ lương tháng hiện tại, tính lương & chốt để Employee xem được ngay
        $period = PayrollPeriod::create([
            'month' => now()->month,
            'year' => now()->year,
            'status' => 'draft',
        ]);

        app(DynamicPayrollEngineService::class)->executePayrollPeriod($period->id);
        $period->update(['status' => 'locked']);
    }
}

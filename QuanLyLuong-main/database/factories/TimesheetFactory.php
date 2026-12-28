<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class TimesheetFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(['present', 'present', 'late', 'absent']);
        return [
            'employee_id' => Employee::inRandomOrder()->first()?->id ?? 1,
            'date' => fake()->dateTimeBetween('-15 days', 'now')->format('Y-m-d'),
            'check_in' => $status === 'absent' ? null : ($status === 'late' ? '08:35:00' : '07:55:00'),
            'check_out' => $status === 'absent' ? null : '17:05:00',
            'actual_work_hours' => $status === 'absent' ? 0 : ($status === 'late' ? 7.5 : 8.0),
            'status' => $status,
            'note' => $status === 'late' ? 'Đi muộn quá 15 phút' : null,
        ];
    }
}

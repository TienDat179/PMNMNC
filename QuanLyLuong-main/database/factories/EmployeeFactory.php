<?php

namespace Database\Factories;

use App\Models\SalaryTemplate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'salary_template_id' => SalaryTemplate::inRandomOrder()->first()?->id ?? 1,
            'employee_code' => 'NV-' . fake()->unique()->numerify('###'),
            'full_name' => fake()->name(),
            'status' => 'active',
        ];
    }
}

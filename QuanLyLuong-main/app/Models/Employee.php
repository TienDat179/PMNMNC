<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'salary_template_id', 'employee_code', 'full_name', 'status'];

    public function user() { return $this->belongsTo(User::class); }
    public function salaryTemplate() { return $this->belongsTo(SalaryTemplate::class); }
    public function timesheets() { return $this->hasMany(Timesheet::class); }
    public function timeLogs() { return $this->hasMany(TimeLog::class); }
    public function payrolls() { return $this->hasMany(Payroll::class); }
}

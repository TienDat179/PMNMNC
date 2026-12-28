<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id', 'period_id', 'template_id',
        'total_gross', 'total_tax', 'total_insurance', 'net_pay',
    ];

    public function employee() { return $this->belongsTo(Employee::class); }
    public function period() { return $this->belongsTo(PayrollPeriod::class, 'period_id'); }
    public function template() { return $this->belongsTo(SalaryTemplate::class, 'template_id'); }
}

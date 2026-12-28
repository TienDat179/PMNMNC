<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollPeriod extends Model
{
    protected $fillable = ['month', 'year', 'status'];

    public function payrolls() { return $this->hasMany(Payroll::class, 'period_id'); }
    public function isLocked(): bool { return in_array($this->status, ['locked', 'paid']); }
}

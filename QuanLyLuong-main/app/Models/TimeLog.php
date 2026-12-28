<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeLog extends Model
{
    protected $fillable = ['employee_id', 'logged_at', 'log_type'];
    protected $casts = ['logged_at' => 'datetime'];

    public function employee() { return $this->belongsTo(Employee::class); }
}

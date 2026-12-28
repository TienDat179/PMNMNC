<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryTemplate extends Model
{
    protected $fillable = ['name', 'base_salary', 'allowance', 'formula'];
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Bổ sung cột role vào bảng users mặc định của Laravel
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'employee'])->default('employee')->after('password');
        });

        Schema::create('salary_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('base_salary', 15, 2);
            $table->decimal('allowance', 15, 2)->default(0);
            $table->string('formula')->default('base + allowance');
            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('salary_template_id')->constrained('salary_templates');
            $table->string('employee_code')->unique();
            $table->string('full_name');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        Schema::create('time_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->dateTime('logged_at');
            $table->enum('log_type', ['check_in', 'check_out']);
            $table->timestamps();
        });

        Schema::create('timesheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->float('actual_work_hours')->default(0);
            $table->enum('status', ['present', 'late', 'absent'])->default('present');
            $table->string('note')->nullable();
            $table->timestamps();
            $table->unique(['employee_id', 'date']);
        });

        Schema::create('payroll_periods', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->enum('status', ['draft', 'locked', 'paid'])->default('draft');
            $table->timestamps();
            $table->unique(['month', 'year']);
        });

        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('period_id')->constrained('payroll_periods')->cascadeOnDelete();
            $table->foreignId('template_id')->constrained('salary_templates');
            $table->decimal('total_gross', 15, 2);
            $table->decimal('total_tax', 15, 2);
            $table->decimal('total_insurance', 15, 2);
            $table->decimal('net_pay', 15, 2);
            $table->timestamps();
            $table->unique(['employee_id', 'period_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
        Schema::dropIfExists('payroll_periods');
        Schema::dropIfExists('timesheets');
        Schema::dropIfExists('time_logs');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('salary_templates');
        Schema::table('users', fn(Blueprint $table) => $table->dropColumn('role'));
    }
};

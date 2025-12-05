<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id',
        'base_salary',
        'allowances',
        'deductions',
        'overtime_pay',
        'bonus',
        'tax_deduction',
        'total_pay',
        'month_year',
        'notes',
        'status',
    ];

    /**
     * Get the employee that owns the payroll.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the formatted base salary.
     */
    public function getFormattedBaseSalaryAttribute()
    {
        return 'Rp ' . number_format($this->base_salary, 0, ',', '.');
    }

    /**
     * Get the formatted allowances.
     */
    public function getFormattedAllowancesAttribute()
    {
        return 'Rp ' . number_format($this->allowances, 0, ',', '.');
    }

    /**
     * Get the formatted deductions.
     */
    public function getFormattedDeductionsAttribute()
    {
        return 'Rp ' . number_format($this->deductions, 0, ',', '.');
    }

    /**
     * Get the formatted overtime pay.
     */
    public function getFormattedOvertimePayAttribute()
    {
        return 'Rp ' . number_format($this->overtime_pay, 0, ',', '.');
    }

    /**
     * Get the formatted bonus.
     */
    public function getFormattedBonusAttribute()
    {
        return 'Rp ' . number_format($this->bonus, 0, ',', '.');
    }

    /**
     * Get the formatted tax deduction.
     */
    public function getFormattedTaxDeductionAttribute()
    {
        return 'Rp ' . number_format($this->tax_deduction, 0, ',', '.');
    }

    /**
     * Get the formatted total pay.
     */
    public function getFormattedTotalPayAttribute()
    {
        return 'Rp ' . number_format($this->total_pay, 0, ',', '.');
    }

    /**
     * Get the month name from month_year.
     */
    public function getMonthNameAttribute()
    {
        $date = \DateTime::createFromFormat('Y-m', $this->month_year);
        return $date ? $date->format('F Y') : '';
    }
}
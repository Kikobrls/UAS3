<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    protected $fillable = [
        'name',
        'description',
        'base_salary',
    ];

    /**
     * Get the employees for the position.
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    /**
     * Get the formatted base salary.
     */
    public function getFormattedBaseSalaryAttribute()
    {
        return 'Rp ' . number_format($this->base_salary, 0, ',', '.');
    }
}
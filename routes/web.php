<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboard;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboard;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\SalaryController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Manager\EmployeeController as ManagerEmployeeController;
use App\Http\Controllers\Manager\PayrollController as ManagerPayrollController;
use App\Http\Controllers\Employee\PayrollController as EmployeePayrollController;
use App\Http\Controllers\Employee\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes...
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
    
    // CRUD Routes
    Route::resource('/employees', EmployeeController::class)->names('admin.employees');
    Route::resource('/positions', PositionController::class)->names('admin.positions');
    Route::resource('/salaries', SalaryController::class)->names('admin.salaries');
    Route::get('/salaries/position-details/{employeeId}', [SalaryController::class, 'getPositionDetails'])->name('admin.salaries.position-details');
    Route::get('/salaries/demo', function () {
        return view('admin.salaries.demo');
    })->name('admin.salaries.demo');
    Route::resource('/payrolls', PayrollController::class)->names('admin.payrolls');
    Route::get('/payrolls/generate', [PayrollController::class, 'showGenerateForm'])->name('admin.payrolls.generate.form');
    Route::post('/payrolls/generate', [PayrollController::class, 'generate'])->name('admin.payrolls.generate');
    
    // Reports Routes
    Route::get('/reports', [ReportsController::class, 'index'])->name('admin.reports.index');
    Route::get('/reports/employees', [ReportsController::class, 'employeeReport'])->name('admin.reports.employees');
    Route::get('/reports/payrolls', [ReportsController::class, 'payrollReport'])->name('admin.reports.payrolls');
    Route::get('/reports/salaries', [ReportsController::class, 'salaryReport'])->name('admin.reports.salaries');
    Route::get('/reports/export/{type}', [ReportsController::class, 'export'])->name('admin.reports.export');
});

// Manager Routes
Route::middleware(['auth', 'manager'])->prefix('manager')->group(function () {
    Route::get('/dashboard', [ManagerDashboard::class, 'index'])->name('manager.dashboard');
    
    // Manager specific routes
    Route::resource('/employees', ManagerEmployeeController::class)->names('manager.employees');
    Route::resource('/payrolls', ManagerPayrollController::class)->names('manager.payrolls');
});

// Employee Routes
Route::middleware(['auth', 'employee'])->prefix('employee')->group(function () {
    Route::get('/dashboard', [EmployeeDashboard::class, 'index'])->name('employee.dashboard');
    
    // Employee specific routes
    Route::resource('/payrolls', EmployeePayrollController::class)->names('employee.payrolls')->only(['index', 'show']);
    Route::get('/profile', [ProfileController::class, 'index'])->name('employee.profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('employee.profile.update');
    Route::get('/profile/password', [ProfileController::class, 'showChangePasswordForm'])->name('employee.profile.password');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('employee.profile.password.update');
});
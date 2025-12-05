# Payroll Management System

A comprehensive payroll management system built with Laravel and AdminLTE template featuring three user roles: Admin, Manager, and Employee.

## Features

### User Roles

1. **Admin**
   - Full access to all system features
   - Manage employees, positions, salaries, and payroll records
   - Generate reports
   - System configuration

2. **Manager**
   - View employee information
   - Review payroll records
   - Access reports

3. **Employee**
   - View personal information
   - View own payroll records
   - Update profile

### Core Functionality

- **Employee Management**: Create, read, update, and delete employee records
- **Position Management**: Define job positions with descriptions
- **Salary Management**: Configure salary structures with base pay, allowances, deductions, bonuses, and overtime
- **Payroll Processing**: Generate monthly payroll records with automatic calculations
- **Reporting**: Comprehensive reporting system with export capabilities
- **Authentication**: Secure login system with role-based access control

## System Architecture

### Technologies Used

- **Backend**: Laravel 12.x PHP Framework
- **Frontend**: AdminLTE 3.2 Template
- **Database**: MySQL/SQLite
- **Authentication**: Laravel Breeze (custom implementation)

### Database Schema

The system uses the following main tables:

1. **Users**: Core user authentication table with added role column
2. **Employees**: Detailed employee information linked to users
3. **Positions**: Job positions with descriptions
4. **Salaries**: Salary structures with components (base, allowance, deduction, bonus, overtime)
5. **Payrolls**: Generated payroll records with calculated amounts

### Routes

#### Authentication Routes
- `/login` - User login
- `/register` - User registration
- `/logout` - User logout

#### Admin Routes
- `/admin/dashboard` - Admin dashboard
- `/admin/employees` - Employee management
- `/admin/positions` - Position management
- `/admin/salaries` - Salary management
- `/admin/payrolls` - Payroll management
- `/admin/reports` - Reporting system

#### Manager Routes
- `/manager/dashboard` - Manager dashboard

#### Employee Routes
- `/employee/dashboard` - Employee dashboard

## Installation

1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env` and configure database settings
4. Run `php artisan key:generate`
5. Run `php artisan migrate --seed`
6. Run `npm install`
7. Run `npm run dev`
8. Start the development server with `php artisan serve`

## Usage

1. **Admin User**: 
   - Email: admin@example.com
   - Password: password

2. **Manager User**:
   - Email: manager@example.com
   - Password: password

3. **Employee User**:
   - Email: employee@example.com
   - Password: password

## Contributing

This project is a demonstration system. Contributions are welcome for improvements and bug fixes.

## License

This project is open-source and available under the MIT License.
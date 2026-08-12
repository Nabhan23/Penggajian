<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\AllowanceController;
use App\Http\Controllers\DeductionController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\SalarySlipController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MailNotificationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;

Route::get('/', function () {
    return view('landing');
});

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])->middleware('throttle:6,1')->name('verification.send');
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('departments', DepartmentController::class);
        Route::resource('positions', PositionController::class);
        Route::resource('employees', EmployeeController::class);
        Route::get('employees/export/excel', [EmployeeController::class, 'exportExcel'])->name('employees.export.excel');
        Route::get('employees/export/pdf', [EmployeeController::class, 'exportPdf'])->name('employees.export.pdf');
        Route::post('employees/import', [EmployeeController::class, 'import'])->name('employees.import');
        Route::get('attendances/employee/{employee}/history', [AttendanceController::class, 'employeeHistory'])->name('attendances.employee-history');
        Route::resource('attendances', AttendanceController::class);
        Route::post('attendances/quick-attendance', [AttendanceController::class, 'quickAttendance'])->name('attendances.quick-attendance');
        Route::resource('allowances', AllowanceController::class);
        Route::resource('deductions', DeductionController::class);
        Route::resource('payrolls', PayrollController::class);
        Route::resource('leaves', LeaveController::class);
        Route::post('leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
        Route::get('salary-slips/download-all', [SalarySlipController::class, 'downloadAll'])->name('salary-slips.download-all');
        Route::get('salary-slips/{salarySlip}/download', [SalarySlipController::class, 'downloadSlip'])->name('salary-slips.download');
        Route::resource('salary-slips', SalarySlipController::class);
        Route::resource('reports', ReportController::class)->only(['index']);
        Route::get('reports/employee', [ReportController::class, 'employee'])->name('reports.employee');
        Route::get('reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
        Route::get('reports/payroll', [ReportController::class, 'payroll'])->name('reports.payroll');
        Route::post('payrolls/generate', [PayrollController::class, 'generate'])->name('payrolls.generate');
        Route::post('payrolls/{payroll}/mark-paid', [PayrollController::class, 'markPaid'])->name('payrolls.mark-paid');
        Route::post('payrolls/{payroll}/send-notification', [MailNotificationController::class, 'sendPayrollNotification'])->name('payrolls.send-notification');
        Route::post('salary-slips/{salarySlip}/send-notification', [MailNotificationController::class, 'sendSlipNotification'])->name('salary-slips.send-notification');
        Route::post('salary-slips/send-bulk', [MailNotificationController::class, 'sendBulkSlipNotification'])->name('salary-slips.send-bulk');
    });

    Route::middleware('role:hrd')->prefix('hrd')->name('hrd.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'hrd'])->name('dashboard');
        Route::resource('departments', DepartmentController::class);
        Route::resource('positions', PositionController::class);
        Route::resource('employees', EmployeeController::class);
        Route::get('employees/export/excel', [EmployeeController::class, 'exportExcel'])->name('employees.export.excel');
        Route::get('employees/export/pdf', [EmployeeController::class, 'exportPdf'])->name('employees.export.pdf');
        Route::post('employees/import', [EmployeeController::class, 'import'])->name('employees.import');
        Route::get('attendances/employee/{employee}/history', [AttendanceController::class, 'employeeHistory'])->name('attendances.employee-history');
        Route::resource('attendances', AttendanceController::class);
        Route::post('attendances/quick-attendance', [AttendanceController::class, 'quickAttendance'])->name('attendances.quick-attendance');
        Route::resource('leaves', LeaveController::class);
        Route::post('leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
        Route::resource('payrolls', PayrollController::class)->only(['index', 'show']);
        Route::resource('salary-slips', SalarySlipController::class)->only(['index', 'show']);
        Route::resource('reports', ReportController::class)->only(['index']);
        Route::get('reports/employee', [ReportController::class, 'employee'])->name('reports.employee');
        Route::get('reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
    });

    Route::middleware('role:employee')->prefix('employee')->name('employee.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'employee'])->name('dashboard');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/attendances', [AttendanceController::class, 'myAttendance'])->name('attendances.index');
        Route::post('/attendances/check-in', [AttendanceController::class, 'checkIn'])->name('attendances.check-in');
        Route::post('/attendances/check-out', [AttendanceController::class, 'checkOut'])->name('attendances.check-out');
        Route::get('/leaves/create', [LeaveController::class, 'createMyLeave'])->name('leaves.create');
        Route::get('/leaves', [LeaveController::class, 'myLeaves'])->name('leaves.index');
        Route::post('/leaves', [LeaveController::class, 'storeMyLeave'])->name('leaves.store');
        Route::get('/salary-slips', [SalarySlipController::class, 'mySlips'])->name('salary-slips.index');
        Route::get('/salary-slips/{salarySlip}', [SalarySlipController::class, 'myShow'])->name('salary-slips.show');
        Route::get('/salary-slips/{salarySlip}/download', [SalarySlipController::class, 'download'])->name('salary-slips.download');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/{notification}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/notifications/cleanup', [NotificationController::class, 'cleanup'])->name('notifications.cleanup');
});

<?php

use App\Http\Controllers\BirthdayController;
use App\Http\Controllers\DayController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PackageTypeController;
use App\Http\Controllers\PaymentModeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SubPackageController;
use App\Http\Controllers\TimeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\FranchiseController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ChildMemberController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return redirect('/login');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('invoices', InvoiceController::class);
    Route::patch('/invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])->name('invoices.status');
    Route::resource('invoices', InvoiceController::class);
    Route::resource('clients', ClientController::class);
    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.update');

    // Member Routes

    Route::resource('members', MemberController::class);
    Route::patch('members/{member}/status', [MemberController::class, 'updateStatus'])->name('members.update-status');
    Route::patch('members/{member}/activity', [MemberController::class, 'updateLastActivity'])->name('members.update-activity');
    Route::get('/invoices/{id}', [InvoiceController::class, 'showAjax'])->name('invoices.showAjax');
    Route::get('/invoices/fetch', [InvoiceController::class, 'fetch'])->name('invoices.fetch');

    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
    Route::put('/invoices/{invoice}/updateStatus', [InvoiceController::class, 'updateStatus'])->name('invoices.updateStatus');
    Route::get('/invoices/{id}/edit', [InvoiceController::class, 'edit'])->name('invoices.edit');
    Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');

    Route::get('/invoices/{id}', [InvoiceController::class, 'show'])->name('invoices.show');
    // Route::post('/save-invoice', [InvoiceController::class, 'saveInvoice']);
    //Staff

    Route::resource('staff', StaffController::class);
    Route::resource('franchise', FranchiseController::class);
    Route::resource('birthday', BirthdayController::class);
    Route::resource('lead', LeadController::class);

    // Child Member Routes

    Route::resource('members.child_members', ChildMemberController::class)->shallow();
    Route::patch('child_members/{child_member}/status', [ChildMemberController::class, 'updateStatus'])->name('child-members.update-status');
    Route::patch('child_members/{child_member}/activity', [ChildMemberController::class, 'updateLastActivity'])->name('child-members.update-activity');

    Route::resource('packages', PackageController::class);
    Route::resource('packagetype', PackageTypeController::class);
    Route::resource('days', DayController::class);
    Route::resource('times', TimeController::class);
    Route::resource('paymentmodes', PaymentModeController::class);

    Route::get('/collection_report', [ReportController::class, 'collection_report'])->name('collection_report');
    Route::get('/balance_sheet_report', [ReportController::class, 'balance_sheet_report'])->name('balance_sheet_report');
    Route::get('/balance_report', [ReportController::class, 'balance_report'])->name('balance_report');
    Route::get('/sales_report', [ReportController::class, 'sales_report'])->name('sales_report');

    Route::get('/export-enrollment-report', [ReportController::class, 'exportEnrollmentReport'])->name('export.enrollment');
    Route::get('/members/{id}/registration-fee', [MemberController::class, 'getRegistrationFee'])
        ->name('members.registrationFee');

    Route::get('/admin/notifications', function () {
        $admin = auth()->user();
        return $admin->notifications;
    });


    Route::get('/admin/unread-notifications', function () {
        $admin = auth()->user();
        return $admin->unreadNotifications;
    });
    Route::get('/notifications/mark-read', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.markRead');

});



<?php

use App\Http\Controllers\Admin\BillingController;
use App\Http\Controllers\Admin\BillingNoteController;
use App\Http\Controllers\Admin\ClientIssueController;
use App\Http\Controllers\Admin\ClientReceiveController;
use App\Http\Controllers\Admin\ClientsController;
use App\Http\Controllers\Admin\GodownController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WorkOrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\EnsureActiveUser;
use Illuminate\Support\Facades\Route;

// Redirect root to Login or Admin
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Panel Routes using Custom Bootstrap Theme
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureActiveUser::class])->group(function () {
    Route::middleware('can:access-dashboard')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard.alias');
    });

    // Administration: Users, Roles & Settings
    Route::middleware('can:manage-users')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users');
        Route::get('/users/export', [UserController::class, 'export'])->name('users.export');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/roles', [AdminController::class, 'roles'])->name('roles');
    });

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/settings', fn () => redirect()->route('admin.profile'))->name('settings');

    Route::middleware('can:view-activity-log')->group(function () {
        Route::get('/activity-log', [AdminController::class, 'activityLog'])->name('activity-log');
        Route::get('/activity-log/export', [AdminController::class, 'exportActivityLog'])->name('activity-log.export');
    });

    // Inventory & Masters
    Route::middleware('can:access-inventory')->group(function () {
        Route::get('/inventory', [AdminController::class, 'inventory'])->name('inventory');
        Route::patch('items/{item}/toggle-status', [ItemController::class, 'toggleStatus'])->name('items.toggle-status');
        Route::resource('items', ItemController::class);
        Route::resource('godowns', GodownController::class)->except(['show']);

        Route::get('stock', [StockController::class, 'index'])->name('stock.index');
        Route::post('stock/add', [StockController::class, 'storeAddStock'])->name('stock.add.store');
        Route::get('stock/{item}/history', [StockController::class, 'history'])->name('stock.history');
        Route::get('stock/{item}/adjust', [StockController::class, 'adjust'])->name('stock.adjust.form');
        Route::post('stock/{item}/adjust', [StockController::class, 'storeAdjustment'])->name('stock.adjust.store');
    });

    // Clients / CRM
    Route::middleware('can:access-clients')->group(function () {
        Route::resource('clients', ClientsController::class);
        Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    });

    // Operations & Billing
    Route::middleware('can:access-operations')->group(function () {
        Route::get('issue-to-client/{issue_to_client}/pdf', [ClientIssueController::class, 'pdf'])->name('issue-to-client.pdf');
        Route::post('issue-to-client/{issue_to_client}/approve', [ClientIssueController::class, 'approve'])->name('issue-to-client.approve');
        Route::post('issue-to-client/{issue_to_client}/cancel', [ClientIssueController::class, 'cancel'])->name('issue-to-client.cancel');
        Route::post('issue-to-client/{issue_to_client}/send-email', [ClientIssueController::class, 'sendEmail'])->name('issue-to-client.send-email');
        Route::resource('issue-to-client', ClientIssueController::class)->except(['edit', 'update']);

        Route::get('receive-from-client/{receive_from_client}/pdf', [ClientReceiveController::class, 'pdf'])->name('receive-from-client.pdf');
        Route::post('receive-from-client/{receive_from_client}/approve', [ClientReceiveController::class, 'approve'])->name('receive-from-client.approve');
        Route::post('receive-from-client/{receive_from_client}/cancel', [ClientReceiveController::class, 'cancel'])->name('receive-from-client.cancel');
        Route::post('receive-from-client/{receive_from_client}/send-email', [ClientReceiveController::class, 'sendEmail'])->name('receive-from-client.send-email');
        Route::get('receive-from-client/client-stock/{client}', [ClientReceiveController::class, 'clientStock'])->name('receive-from-client.client-stock');
        Route::get('receive-from-client/client-issues/{client}', [ClientReceiveController::class, 'clientIssues'])->name('receive-from-client.client-issues');
        Route::resource('receive-from-client', ClientReceiveController::class)->except(['edit', 'update']);

        // Quotation Module Routes
        Route::get('quotations/{quotation}/pdf', [QuotationController::class, 'pdf'])->name('quotations.pdf');
        Route::post('quotations/{quotation}/approve', [QuotationController::class, 'approve'])->name('quotations.approve');
        Route::post('quotations/{quotation}/cancel', [QuotationController::class, 'cancel'])->name('quotations.cancel');
        Route::post('quotations/{quotation}/activate', [QuotationController::class, 'activate'])->name('quotations.activate');
        Route::resource('quotations', QuotationController::class);

        // Work Order Module Routes
        Route::get('clients/{client}/work-orders', [WorkOrderController::class, 'byClient'])->name('clients.work-orders');
        Route::get('work-orders/{work_order}/pdf', [WorkOrderController::class, 'pdf'])->name('work-orders.pdf');
        Route::post('work-orders/{work_order}/activate', [WorkOrderController::class, 'activate'])->name('work-orders.activate');
        Route::resource('work-orders', WorkOrderController::class);

        // Billing & Invoices Module Routes
        Route::get('billing/generate-data', [BillingController::class, 'generateBillData'])->name('billing.generate-data');
        Route::get('billing/client-receives/{client}', [BillingController::class, 'clientReceives'])->name('billing.client-receives');
        Route::get('billing/generate-from-receive/{receive}', [BillingController::class, 'generateFromReceive'])->name('billing.generate-from-receive');
        Route::get('billing/{billing}/pdf', [BillingController::class, 'pdf'])->name('billing.pdf');
        Route::post('billing/{billing}/cancel', [BillingController::class, 'cancel'])->name('billing.cancel');
        Route::post('billing/{billing}/cancel-zero', [BillingController::class, 'cancelZero'])->name('billing.cancel-zero');
        Route::post('billing/{billing}/uncancel', [BillingController::class, 'uncancel'])->name('billing.uncancel');
        Route::resource('billing', BillingController::class)->except(['edit', 'update']);

        // Credit Note & Debit Note Routes
        Route::get('credit-notes', [BillingNoteController::class, 'creditIndex'])->name('credit-notes.index');
        Route::get('credit-notes/create', [BillingNoteController::class, 'createCredit'])->name('credit-notes.create');
        Route::get('debit-notes', [BillingNoteController::class, 'debitIndex'])->name('debit-notes.index');
        Route::get('debit-notes/create', [BillingNoteController::class, 'createDebit'])->name('debit-notes.create');
        Route::get('billing-notes/invoice-details/{billing}', [BillingNoteController::class, 'invoiceDetails'])->name('billing-notes.invoice-details');
        Route::get('billing-notes/{billing_note}/pdf', [BillingNoteController::class, 'pdf'])->name('billing-notes.pdf');
        Route::post('billing-notes/{billing_note}/cancel', [BillingNoteController::class, 'cancel'])->name('billing-notes.cancel');
        Route::post('billing-notes/{billing_note}/uncancel', [BillingNoteController::class, 'uncancel'])->name('billing-notes.uncancel');
        Route::resource('billing-notes', BillingNoteController::class)->except(['edit', 'update']);

        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::get('/orders/{orderNo?}/download-pdf', [AdminController::class, 'downloadInvoice'])->name('orders.pdf.download');
        Route::get('/orders/{orderNo?}/stream-pdf', [AdminController::class, 'streamInvoice'])->name('orders.pdf.stream');
    });
});

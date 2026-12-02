<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentContactController;
use App\Http\Controllers\StudentAdmissionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\ProductStockController;
use App\Http\Controllers\SaleInvoiceController;
use App\Http\Controllers\PaymentVoucherController;

// frontend routes

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/home', [FrontendController::class, 'home'])->name('home');
Route::get('/about-us', [FrontendController::class, 'about'])->name('about');
Route::get('/contact-us', [FrontendController::class, 'contact'])->name('contact');
Route::post('/contact-submit', [FrontendController::class, 'send'])->name('contact.send');
Route::post('/apply', [FrontendController::class, 'sendRegistration'])->name('student.register');

Route::resource('studentAdmission', StudentAdmissionController::class);
Route::resource('studentContact', StudentContactController::class);

// Admin Dashboard Routes

Route::middleware(['auth', 'verified'])->group(function () {

    Route::resource('dashboard', DashboardController::class);
    Route::resource('users', UserController::class);
    Route::resource('accounts', AccountController::class)->only(['index', 'store', 'update', 'destroy']);

    // Products Management Routes
    Route::resource('products', ProductController::class)->only(['index', 'store', 'update']);
    Route::get('products/{product}/detail', [ProductDetailController::class, 'show'])->name('products.detail');
    Route::put('products/{product}/colours', [ProductDetailController::class, 'saveColours'])->name('products.colours.save');
    Route::get('products/{product}/colours/{colour}/stock-in', [ProductStockController::class, 'createIn'])->name('products.stock-in.create');
    Route::post('products/{product}/colours/{colour}/stock-in', [ProductStockController::class, 'storeIn'])->name('products.stock-in.store');
    Route::get('products/{product}/colours/{colour}/stock-out', [ProductStockController::class, 'createOut'])->name('products.stock-out.create');
    Route::post('products/{product}/colours/{colour}/stock-out', [ProductStockController::class, 'storeOut'])->name('products.stock-out.store');

    // Sale Invoices Routes
    Route::get('sale-invoices/create', [SaleInvoiceController::class, 'create'])->name('sale-invoices.create');
    Route::get('retail-invoices/create', [SaleInvoiceController::class, 'createRetail'])->name('retail-invoices.create');
    Route::post('sale-invoices', [SaleInvoiceController::class, 'store'])->name('sale-invoices.store');
    Route::get('sale-invoices/customer/{account}', [SaleInvoiceController::class, 'byCustomer'])->name('sale-invoices.by-customer');
    Route::post('sale-invoices/verify-password', [SaleInvoiceController::class, 'verifyPassword'])->name('sale-invoices.verify-password');

    // Payment Vouchers Routes
    Route::get('payment-vouchers/create', [PaymentVoucherController::class, 'create'])->name('payment-vouchers.create');
    Route::post('payment-vouchers', [PaymentVoucherController::class, 'store'])->name('payment-vouchers.store');


        //  Role Route
    Route::resource('roles', RoleController::class);
    Route::get('/assign-role', [RoleController::class, 'showAssignRole'])->name('show.assign.role.form');
    Route::post('/assign-role', [RoleController::class, 'assignRole'])->name('assign.role');


    // Activity Log Route
    Route::get('activity-logs', [DashboardController::class, 'activitylog'])->name('activitylog.activitylog');
    Route::delete('activity-logs/{activity}', [DashboardController::class, 'destroyActivityLog'])->name('activitylog.destroy');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

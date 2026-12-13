<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\ProductStockController;
use App\Http\Controllers\SaleInvoiceController;
use App\Http\Controllers\PaymentVoucherController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProductHistoryController;
use App\Http\Controllers\PurchaseProductController;

// frontend routes

Route::get('/', function () {
    return redirect()->route('login');
});

// Route::get('/home', [FrontendController::class, 'home'])->name('home');
// Route::get('/about-us', [FrontendController::class, 'about'])->name('about');
// Route::get('/contact-us', [FrontendController::class, 'contact'])->name('contact');
// Route::post('/contact-submit', [FrontendController::class, 'send'])->name('contact.send');
// Route::post('/apply', [FrontendController::class, 'sendRegistration'])->name('student.register');

// Admin Dashboard Routes

Route::middleware(['auth', 'verified'])->group(function () {

    Route::resource('dashboard', DashboardController::class);
    Route::resource('users', UserController::class);
    Route::middleware('module:Add New Customers')->group(function () {
        Route::get('accounts/deactive', [AccountController::class, 'deactive'])->name('accounts.deactive');
        Route::patch('accounts/{account}/activate', [AccountController::class, 'activate'])->name('accounts.activate');
        Route::resource('accounts', AccountController::class)->only(['index', 'store', 'update', 'destroy']);
    });

    // Products Management Routes
    Route::middleware('module:Add New Product')->group(function () {
        Route::get('products/deactive', [ProductController::class, 'deactive'])->name('products.deactive');
        Route::patch('products/{product}/activate', [ProductController::class, 'activate'])->name('products.activate');
        Route::resource('products', ProductController::class)->only(['index', 'store', 'update']);
    });
    Route::get('products/{product}/detail', [ProductDetailController::class, 'show'])->name('products.detail');
    Route::put('products/{product}/colours', [ProductDetailController::class, 'saveColours'])->name('products.colours.save');
    Route::get('products/{product}/colours/{colour}/stock-in', [ProductStockController::class, 'createIn'])->name('products.stock-in.create');
    Route::post('products/{product}/colours/{colour}/stock-in', [ProductStockController::class, 'storeIn'])->name('products.stock-in.store');
    Route::get('products/{product}/colours/{colour}/stock-out', [ProductStockController::class, 'createOut'])->name('products.stock-out.create');
    Route::post('products/{product}/colours/{colour}/stock-out', [ProductStockController::class, 'storeOut'])->name('products.stock-out.store');
    Route::get('stock-out', [ProductStockController::class, 'index'])->name('stock-out.index');
    Route::post('stock-out', [ProductStockController::class, 'storeMultiple'])->name('stock-out.store');
    Route::get('stock-in-history', [ProductStockController::class, 'stockInHistory'])->name('stock-in-history.index');
    Route::get('products/history', [ProductHistoryController::class, 'index'])->name('products.history');
    Route::get('products/history/customer/{account}', [ProductHistoryController::class, 'customer'])->name('products.history.customer');

    // Purchase Products Routes
    Route::middleware('module:Add New Purchase Product')->group(function () {
        Route::post('purchase-products/verify-password', [PurchaseProductController::class, 'verifyPassword'])->name('purchase-products.verify-password');
        Route::get('purchase-products/{purchaseProduct}/edit', [PurchaseProductController::class, 'edit'])->name('purchase-products.edit');
        Route::get('purchase-products/{purchaseProduct}', [PurchaseProductController::class, 'show'])->name('purchase-products.show');
        Route::resource('purchase-products', PurchaseProductController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['purchase-products' => 'purchaseProduct']);
    });

    // Sale Invoices Routes
    Route::get('sale-invoices/create', [SaleInvoiceController::class, 'create'])->name('sale-invoices.create');
    Route::get('retail-invoices/create', [SaleInvoiceController::class, 'createRetail'])->name('retail-invoices.create');
    Route::get('retail-invoices/customers/{retailCustomer}/invoices', [SaleInvoiceController::class, 'retailCustomerInvoices'])->name('retail-invoices.customers.invoices');
    Route::post('sale-invoices', [SaleInvoiceController::class, 'store'])->name('sale-invoices.store');
    Route::get('sale-invoices/{saleInvoice}', [SaleInvoiceController::class, 'show'])->name('sale-invoices.show');
    Route::get('sale-invoices/{saleInvoice}/pdf', [SaleInvoiceController::class, 'downloadSaleInvoicePdf'])->name('sale-invoices.pdf');
    Route::get('sale-invoices/customer/{account}', [SaleInvoiceController::class, 'byCustomer'])->name('sale-invoices.by-customer');
    Route::post('sale-invoices/verify-password', [SaleInvoiceController::class, 'verifyPassword'])->name('sale-invoices.verify-password');

    // Payment Vouchers Routes
    Route::get('payment-vouchers/create', [PaymentVoucherController::class, 'create'])->name('payment-vouchers.create');
    Route::post('payment-vouchers', [PaymentVoucherController::class, 'store'])->name('payment-vouchers.store');
    Route::get('receipt-vouchers/create', [PaymentVoucherController::class, 'receipt'])->name('receipt-vouchers.create');
    Route::get('receipt-vouchers/customers/{account}/balance', [PaymentVoucherController::class, 'customerBalance'])->name('receipt-vouchers.customer-balance');
    Route::post('receipt-vouchers', [PaymentVoucherController::class, 'storeReceipt'])->name('receipt-vouchers.store');
    Route::post('receipt-vouchers/adjustments', [PaymentVoucherController::class, 'storeAdjustment'])->name('receipt-vouchers.adjustments.store');
    Route::post('receipt-vouchers/verify-password', [PaymentVoucherController::class, 'verifyPassword'])->name('receipt-vouchers.verify-password');

    // Reports Routes
    Route::get('reports/invoice-preview', [ReportController::class, 'invoicePreview'])->name('reports.invoice-preview');
    Route::post('reports/invoice-preview/search', [ReportController::class, 'searchInvoicePreview'])->name('reports.invoice-preview.search');
    Route::get('reports/ledger', [ReportController::class, 'ledger'])->name('reports.ledger');
    Route::post('reports/ledger/search', [ReportController::class, 'searchLedger'])->name('reports.ledger.search');
    Route::get('reports/debtor', [ReportController::class, 'debtor'])->name('reports.debtor');
    Route::post('reports/debtor/search', [ReportController::class, 'searchDebtor'])->name('reports.debtor.search');
    Route::get('reports/day-book', [ReportController::class, 'dayBook'])->name('reports.day-book');
    Route::post('reports/day-book/search', [ReportController::class, 'searchDayBook'])->name('reports.day-book.search');
    Route::get('reports/cbm', [ReportController::class, 'cbm'])->name('reports.cbm');
    Route::post('reports/cbm/search', [ReportController::class, 'searchCbm'])->name('reports.cbm.search');
    Route::get('reports/retail-sale', [ReportController::class, 'retailSale'])->name('reports.retail-sale');
    Route::post('reports/retail-sale/search', [ReportController::class, 'searchRetailSale'])->name('reports.retail-sale.search');
    Route::get('reports/purchase-history', [ReportController::class, 'purchaseHistory'])->name('reports.purchase-history');
    Route::post('reports/purchase-history/search', [ReportController::class, 'searchPurchaseHistory'])->name('reports.purchase-history.search');
    Route::get('reports/purchase-history/{purchaseProduct}/invoice', [ReportController::class, 'purchaseHistoryInvoice'])->name('reports.purchase-history.invoice');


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

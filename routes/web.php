<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\Purchase_productController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\Sale_productController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\LogController;

// Route::get('/', function () {
//     return redirect('/login');
// });

Route::get('/', [MainController::class, 'index'])->name('pages.index');


// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');
    Route::get('logout', function () {
        auth()->logout();
        return redirect('/');
    })->middleware('auth')->name('logout');
    
Route::middleware(['auth', 'verified'])->group(function () {

    Route::resource('user', UserController::class);



    Route::resource('role', RoleController::class);
    Route::resource('product', ProductController::class);
    Route::get('/stock_report', [ProductController::class, 'stock_report'])->name('stock_report');

    Route::resource('purchase', PurchaseController::class);
    Route::post('/purchases_by_date', [PurchaseController::class, 'purchases_by_date'])->name('purchases_by_date');
    Route::post('/store_supplier', [PurchaseController::class, 'store_supplier'])->name('store_supplier');
    Route::post('/save_purchase', [PurchaseController::class, 'save_purchase'])->name('save_purchase');
    Route::post('/cancel_purchase', [PurchaseController::class, 'cancel_purchase'])->name('cancel_purchase');

    Route::match(['get','post'],'/empty_purchases', [PurchaseController::class, 'empty_purchases'])->name('empty_purchases');
    Route::match(['get','post'],'/pending_purchases', [PurchaseController::class, 'pending_purchases'])->name('pending_purchases');
    Route::match(['get','post'],'/canceled_purchases', [PurchaseController::class, 'canceled_purchases'])->name('canceled_purchases');
    Route::match(['get','post'],'/done_purchases', [PurchaseController::class, 'done_purchases'])->name('done_purchases');
    Route::match(['get','post'],'/trending_products_report_purchase', [PurchaseController::class, 'trending_products_report_purchase'])->name('trending_products_report_purchase');

    Route::resource('sale', SaleController::class);
    Route::post('/sales_by_date', [SaleController::class, 'sales_by_date'])->name('sales_by_date');
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');

    Route::post('/store_customer', [SaleController::class, 'store_customer'])->name('store_customer');
    Route::post('/save_sale', [SaleController::class, 'save_sale'])->name('save_sale');
    Route::post('/cancel_sale', [SaleController::class, 'cancel_sale'])->name('cancel_sale');
    



    Route::get('/sale/{id}/generate-bill', [SaleController::class, 'generateBill'])->name('sale.generateBill');

    Route::post('/generate-report', [SaleController::class, 'generateReport'])->name('sales.generate_report');


    


    Route::match(['get','post'],'/empty_sales', [SaleController::class, 'empty_sales'])->name('empty_sales');
    Route::match(['get','post'],'/pending_sales', [SaleController::class, 'pending_sales'])->name('pending_sales');
    Route::match(['get','post'],'/canceled_sales', [SaleController::class, 'canceled_sales'])->name('canceled_sales');
    Route::match(['get','post'],'/done_sales', [SaleController::class, 'done_sales'])->name('done_sales');
    Route::match(['get','post'],'/trending_products_report', [SaleController::class, 'trending_products_report'])->name('trending_products_report');
    Route::get('/benefit_report', [SaleController::class, 'benefit_report'])->name('benefit_report');
    Route::post('/benefit_report_by_date', [SaleController::class, 'benefit_report_by_date'])->name('benefit_report_by_date');

    Route::resource('purchase_product', Purchase_productController::class);
    Route::resource('sale_product', Sale_productController::class);

    Route::resource('category', CategoryController::class);
    Route::resource('customer', CustomerController::class);
    Route::resource('supplier', SupplierController::class);
    Route::resource('help', HelpController::class);

    Route::resource('dashboard', DashboardController::class);
    Route::get('/dayReport', [DashboardController::class, 'dayReport'])->name('dayReport');
    Route::get('/monthReport', [DashboardController::class, 'monthReport'])->name('monthReport');
    Route::get('/yearReport', [DashboardController::class, 'yearReport'])->name('yearReport');


    Route::get('/logs', [LogController::class, 'showLogs'])->name('logs.index');

});

require __DIR__.'/auth.php';

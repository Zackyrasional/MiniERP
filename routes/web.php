<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeliveryOrderController;
use App\Http\Controllers\FundRequestController;

Auth::routes([
    'register' => false,
    'reset'    => false,
    'verify'   => false,
]);

Route::get('/', function () {
    return redirect('/login');
});
Route::get('/home', function () {
    if (auth()->check()) {
        return redirect(auth()->user()->redirectPath());
    }
    return redirect('/login');
});

Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('delivery_orders', DeliveryOrderController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::patch('/delivery_orders/{delivery_order}/update-status', [DeliveryOrderController::class, 'updateStatus']);
    Route::get('/delivery_orders/{delivery_order}/print', [DeliveryOrderController::class, 'printPdf']);

    Route::get('/fund_requests/export', [FundRequestController::class, 'exportExcel']);
    Route::resource('fund_requests', FundRequestController::class)->only(['index', 'create', 'store']);
    Route::patch('/fund_requests/{fund_request}/update-status', [FundRequestController::class, 'updateStatus']);

});
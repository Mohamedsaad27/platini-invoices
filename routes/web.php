<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseInvoiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return redirect()->route('purchase-invoices.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::resource('purchase-invoices', PurchaseInvoiceController::class);

Route::get('/purchase-invoices/search', [PurchaseInvoiceController::class, 'search'])->name('purchase-invoices.search');

Route::get('/purchase-invoices/filter', [PurchaseInvoiceController::class, 'filter'])->name('purchase-invoices.filter');

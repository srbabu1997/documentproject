<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;


Route::get('/mail-test', function () {
    try {
        
        Mail::raw('SMTP Test Mail', function ($message) {
            $message->to('babusrbabu1997@gmail.com')
                    ->subject('SMTP Test');
        });

        return "Mail Sent Successfully";
    } catch (\Exception $e) {
        return $e->getMessage();
    }
});


Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/document/{id}', [HomeController::class,'show'])->name('document.show');
Route::post('/enquiry', [HomeController::class,'store'])->name('enquiry.store');
Route::post('/create-order', [PaymentController::class,'createOrder'])->name('payment.create');
Route::post('/verify-payment', [PaymentController::class,'verifyPayment'])->name('payment.verify');

Route::get('/payment-success/{id}', [PaymentController::class,'successPage'])->name('payment.success.page');
Route::get('/payment-failure', [PaymentController::class,'failurePage'])->name('payment.failure');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
     Route::get('/dashboard', [ProfileController::class, 'dashboard'])->name('dashboard');

Route::put('/user/profile', [ProfileController::class, 'update'])->name('profile.update');

// Password update
Route::put('/user/password', [ProfileController::class, 'passwordupdate'])->name('password.update');

     // web.php
Route::get('/profile/password', [ProfileController::class, 'password'])->name('password.change');
Route::post('/profile/password', [ProfileController::class, 'updatePassword']);

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
          Route::get('/orders', [ProfileController::class, 'index'])->name('orders.index');

  Route::get('/documents', [DocumentController::class, 'index'])
        ->name('documents.index');

    Route::get('/documents/create', [DocumentController::class, 'create'])
        ->name('documents.create');

    Route::post('/documents/store', [DocumentController::class, 'store'])
        ->name('documents.store');

    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])
        ->name('documents.edit');

    Route::put('/documents/{document}/update', [DocumentController::class, 'update'])
        ->name('documents.update');

    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])
        ->name('documents.destroy');

});

require __DIR__.'/auth.php';

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
Route::redirect('/', '/payment');
// Ödeme Formu Sayfası
Route::get('/payment', [PaymentController::class, 'showForm'])->name('payment.form');

// Formdan Gelen Veriyi İşleme (Bankaya Gönderme)
Route::post('/payment/process', [PaymentController::class, 'processPayment'])->name('payment.process');

// Bankadan Dönen Sonucu (Callback) Yakalama
Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');

// Başarılı Ödeme Sayfası
Route::get('/payment/success', function () {
    return view('payment.success');
})->name('payment.success');

// Başarısız Ödeme Sayfası
Route::get('/payment/failure', function () {
    return view('payment.failure');
})->name('payment.failure');
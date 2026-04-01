<?php

use App\Http\Controllers\User\AboutController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\User\ChatWidgetController;
use App\Http\Controllers\User\ComingSoonController;
use App\Http\Controllers\User\ContactController;
use App\Http\Controllers\User\LoginController;
use App\Http\Controllers\User\PricingController;
use App\Http\Controllers\User\ServiceController;
use App\Http\Controllers\User\SlotBookingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;

Route::post('/chat-widget/reply', [ChatWidgetController::class, 'reply'])->name('chat.widget.reply');
Route::get('/', [UserController::class, 'index'])->name('user.home');
Route::get('/contact', [ContactController::class, 'index'])->name('user.contact');
Route::post('/contact/send', [ContactController::class, 'send'])->name('user.contact.send');
Route::get('/pricing', [PricingController::class, 'show'])->name('user.pricing');
Route::get('/about', [AboutController::class, 'index'])->name('user.about');
Route::get('/service', [ServiceController::class, 'index'])->name('user.service');
// Route::post('/register', [AuthController::class, 'register']);
// Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/itr-filing', [ServiceController::class, 'itrFiling'])->name('user.itr-filing');
    Route::post('/itr-filing/submit', [ServiceController::class, 'storeItrApplication'])
        ->name('user.itr-filing.submit');
    Route::get('/gst-filing', [ServiceController::class, 'gstFiling'])->name('user.gst-filing');
});

// Route::get('/itr-filing', [ServiceController::class, 'itrFiling'])->name('user.itr-filing');
// Route::post('/itr-filing/submit', [ServiceController::class, 'storeItrApplication'])->name('itr-filing.submit');
// Route::get('/gst-filing', [ServiceController::class, 'gstFiling'])->name('user.gst-filing');



Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'sendOtp']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify.otp');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('api.register-loading');
Route::post('/register', [AuthController::class, 'register'])->name('api.register');

Route::get('/coming-soon/{page?}', [ComingSoonController::class, 'show'])->name('comingsoon.show');
Route::post('/slot-book', [SlotBookingController::class, 'store'])->name('slot.book');
Route::get('/faq', function () {
    return view('user.faq');
})->name('user.faq');

Route::get('/blog', [\App\Http\Controllers\User\BlogController::class, 'index'])->name('user.blog');
Route::get('/blog/{slug}', [\App\Http\Controllers\User\BlogController::class, 'show'])->name('user.blog.show');

Route::get('/terms', function () {
    return view('user.terms');
})->name('user.terms');

Route::get('/privacy-policy', function () {
    return view('user.privacy');
})->name('user.privacy');

Route::get('/refund-policy', function () {
    return view('user.refund');
})->name('user.refund');

Route::get('/cookies-policy', function () {
    return view('user.cookies');
})->name('user.cookies');

Route::post(
    '/itr-filing/upload-documents',
    [ServiceController::class, 'uploadItrDocuments']
)->name('user.itr.upload-docs');

Route::get(
    '/itr-filing/uploaded-documents/{applicationId}',
    [ServiceController::class, 'getUploadedDocuments']
)->middleware('auth');

Route::post('/itr-filing/payment-request/{id}',
    [ServiceController::class, 'requestOfflinePayment']);

Route::middleware('auth')->group(function () {

    Route::get('/itr-filing/check-email',
        [ServiceController::class, 'checkUserEmail']
    );

    Route::post('/itr-filing/save-email',
        [ServiceController::class, 'saveUserEmail']
    );

});
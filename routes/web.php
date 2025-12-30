<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\ForgotPasswordController;
use App\Http\Controllers\Admin\ResetPasswordController;


// Public Home Page
Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/page/{slug}', [MainController::class, 'show'])->name('page.show');

Route::get('thankyou', [MainController::class, 'thankyou'])->name('thankyou');


Route::post('/submit-enquiry', [EnquiryController::class, 'store'])->name('enquiry.store');



// Admin Login Routes
Route::get('login', [AdminController::class, 'showlogin'])->name('admin.login');
Route::post('admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

 Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// Admin Protected Routes
Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');

    Route::get('/leads', [EnquiryController::class, 'index'])->name('admin.leads-data');
Route::get('/leads/download', [EnquiryController::class, 'downloadExcel'])->name('leads.download');


Route::resource('pages', PageController::class);



    Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout');
});

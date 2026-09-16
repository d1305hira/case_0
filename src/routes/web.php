<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('top');
Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
Route::get('/products', [HomeController::class, 'products'])->name('products');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact/confirm', [HomeController::class, 'contactConfirm'])->name('contact.confirm');
Route::post('/contact/comp', [HomeController::class, 'contactComp'])->name('contact.comp');

$adminPath = env('ADMIN_PATH', 'mng_sec_2026');

Route::prefix($adminPath)->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminController::class, 'showAdminLoginForm'])->name('login');
        Route::post('/login', [AdminController::class, 'adminLogin'])->name('login.post');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/top', [AdminController::class, 'showAdminTop'])->name('top');
        Route::post('/logout', [AdminController::class, 'adminLogout'])->name('logout');
    });
});
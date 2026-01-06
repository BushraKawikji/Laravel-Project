<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/home', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/contact', [PageController::class, 'contact']);
Route::get('/user/{name}', [PageController::class, 'user']);
Route::get('/products', [PageController::class, 'products']);
Route::get('/products/{name}', [PageController::class, 'viewDetails']);
// Route::resource('products', ProductController::class);
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/reports', [AdminController::class, 'report'])->name('reports');
});
Route::get('/contact', [AdminController::class, 'create'])->name('contact.create');
Route::post('/contact', [AdminController::class, 'store'])->name('contact.store');
Route::get('/contact/result', function () {
    return view('contact-result');
})->name('contact.result');


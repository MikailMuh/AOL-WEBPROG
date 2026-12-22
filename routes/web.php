<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

Route::get('/', [HomeController::class,'index']);

Route::get('/language/{locale}', function($locale){
    if(!in_array($locale, ['id', 'en'])){
        abort(400);
    }

    session(['locale' => $locale]);

    return redirect()->back();
})->name('lang.switch');

Auth::routes(['reset' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:organizer'])->group(function () {
    Route::get('/organizer', function () {
        return view('organizer.dashboard');
    });
});

// ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    });

    Route::get('/admin/category', [CategoryController::class,'index']);
    Route::get('/admin/category/create', [CategoryController::class,'create']);
    Route::post('/admin/category/process', [CategoryController::class,'process']);
    Route::get('/admin/category/edit/{id}', [CategoryController::class,'edit']);
    Route::put('/admin/category/update', [CategoryController::class,'update']);
    Route::delete('/admin/category/delete/{id}', [CategoryController::class,'delete']);
});

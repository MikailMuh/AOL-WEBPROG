<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\ConcertController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;


Route::get('/', [HomeController::class,'index']);
Route::get('/concert', [HomeController::class,'concerts']);
Route::get('/concert/{id}', [HomeController::class,'show']);

Route::get('/language/{locale}', function($locale){
    if(!in_array($locale, ['id', 'en'])){
        abort(400);
    }

    session(['locale' => $locale]);

    return redirect()->back();
})->name('lang.switch');

Auth::routes(['reset' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class,'edit']);
    Route::put('/profile/update', [ProfileController::class,'update']);
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/order', [OrderController::class,'index']);
    Route::get('/order/checkout/{ticket_id}', [OrderController::class,'checkout']);
    Route::post('/order/process', [OrderController::class,'process']);
    Route::get('/order/payment/{id}', [OrderController::class,'payment']);
    Route::put('/order/pay', [OrderController::class,'pay']);
    Route::put('/order/cancel/{id}', [OrderController::class,'cancel']);
    Route::get('/order/show/{id}', [OrderController::class,'show']);
});

Route::middleware(['auth', 'role:organizer'])->group(function () {
    Route::get('/organizer', [DashboardController::class,'organizer']);

    Route::get('/organizer/concert', [ConcertController::class,'index']);
    Route::get('/organizer/concert/create', [ConcertController::class,'create']);
    Route::post('/organizer/concert/process', [ConcertController::class,'process']);
    Route::get('/organizer/concert/edit/{id}', [ConcertController::class,'edit']);
    Route::put('/organizer/concert/update', [ConcertController::class,'update']);
    Route::delete('/organizer/concert/delete/{id}', [ConcertController::class,'delete']);

    Route::get('/organizer/ticket/{concert_id}', [TicketController::class,'index']);
    Route::get('/organizer/ticket/create/{concert_id}', [TicketController::class,'create']);
    Route::post('/organizer/ticket/process', [TicketController::class,'process']);
    Route::get('/organizer/ticket/edit/{id}', [TicketController::class,'edit']);
    Route::put('/organizer/ticket/update', [TicketController::class,'update']);
    Route::delete('/organizer/ticket/delete/{id}', [TicketController::class,'delete']);
});

// ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [DashboardController::class,'admin']);
    Route::get('/admin/concert', [DashboardController::class,'concerts']);
    Route::get('/admin/order', [DashboardController::class,'orders']);

    Route::get('/admin/category', [CategoryController::class,'index']);
    Route::get('/admin/category/create', [CategoryController::class,'create']);
    Route::post('/admin/category/process', [CategoryController::class,'process']);
    Route::get('/admin/category/edit/{id}', [CategoryController::class,'edit']);
    Route::put('/admin/category/update', [CategoryController::class,'update']);
    Route::delete('/admin/category/delete/{id}', [CategoryController::class,'delete']);

    Route::get('/admin/venue', [VenueController::class,'index']);
    Route::get('/admin/venue/create', [VenueController::class,'create']);
    Route::post('/admin/venue/process', [VenueController::class,'process']);
    Route::get('/admin/venue/edit/{id}', [VenueController::class,'edit']);
    Route::put('/admin/venue/update', [VenueController::class,'update']);
    Route::delete('/admin/venue/delete/{id}', [VenueController::class,'delete']);

    Route::get('/admin/user', [UserController::class,'index']);
    Route::get('/admin/user/create', [UserController::class,'create']);
    Route::post('/admin/user/process', [UserController::class,'process']);
    Route::get('/admin/user/edit/{id}', [UserController::class,'edit']);
    Route::put('/admin/user/update', [UserController::class,'update']);
    Route::delete('/admin/user/delete/{id}', [UserController::class,'delete']);
});

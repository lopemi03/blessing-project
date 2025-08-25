<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

     Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
     Route::get('/admin/events', [AdminController::class, 'events'])->name('admin.events');
     Route::get('/dashboard', [EventController::class, 'index'])->name('dashboard');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::post('/book/{event}', [BookingController::class, 'store'])->name('book.event');
    Route::post('/add/event', [AdminController::class, 'store'])->name('events.store');
    Route::put('/update/{event}', [AdminController::class, 'update'])->name('events.update');
    Route::delete('/delete/{event}', [AdminController::class, 'destroy'])->name('events.destroy');
});

require __DIR__.'/auth.php';

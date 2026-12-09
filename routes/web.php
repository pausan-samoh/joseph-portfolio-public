<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeatController;

Route::get('/', [SeatController::class, 'index'])->name('home');
Route::get('/history', [SeatController::class, 'history'])->name('history');
Route::get('/charecter', [SeatController::class, 'charecter'])->name('charecter');
Route::get('/zone', [SeatController::class, 'zone'])->name('zone');

Route::get('/seat-vip1', [SeatController::class, 'seatVip1'])->name('seat.vip1');
Route::get('/seat-vip2', [SeatController::class, 'seatVip2'])->name('seat.vip2');
Route::get('/seat-standard1', [SeatController::class, 'seatStandard1'])->name('seat.standard1');
Route::get('/seat-standard2', [SeatController::class, 'seatStandard2'])->name('seat.standard2');

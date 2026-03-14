<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome'); 
})->name('dashboard');

Route::get('/orders/all', function () { return view('orders.all'); })->name('orders.all');
Route::get('/orders/courses', function () { return view('orders.courses'); })->name('orders.courses');
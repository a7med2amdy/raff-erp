<?php

use App\Http\Controllers\SwitchLocaleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/locale/{locale}', SwitchLocaleController::class)
    ->middleware('throttle:10,1')
    ->name('locale.switch');

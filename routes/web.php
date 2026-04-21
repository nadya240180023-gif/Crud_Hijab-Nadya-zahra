<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HijabController;

Route::get('/', function () {
    return redirect('/hijab');
});

Route::resource('hijab', HijabController::class);
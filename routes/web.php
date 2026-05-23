<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
/*
Route::get('/', function () {
    return view('welcome');
});
*/

Route::get('/', [ReportController::class, 'index'])->name('report');


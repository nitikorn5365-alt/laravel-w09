<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
route::resource('movie', MovieController::class);
Route::get('/', function () {
    return view('welcome');
});

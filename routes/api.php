<?php

use App\Http\Controllers\EventsController;
use App\Http\Controllers\UserRegistrationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('/login',[UserRegistrationController::class,'login']);
 Route::post('/register',[UserRegistrationController::class,'register']);
 
Route::middleware(['auth:sanctum'])->group(function () {
 Route::apiResource('/events',EventsController::class);
}
);
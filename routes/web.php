<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;
use App\Models\Job;
use GuzzleHttp\Middleware;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\Rules\Can;

// Route::get('/', function () {
//     return view("home");
// });
Route::view('/', 'home');

Route::get('/jobs', [JobController::class, 'index']);
Route::get('/jobs/create', [JobController::class, 'create'])->middleware('auth'); 
Route::post('/jobs', [JobController::class, 'store']);
Route::get('/jobs/{job}', [JobController::class, 'show']);
Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])
->middleware('auth')
->can('edit' ,'job');
Route::patch('/jobs/{job}', [JobController::class, 'update'])
->middleware('auth')
->can('edit', 'job');
Route::delete('/jobs/{job}', [JobController::class, 'destroy'])
->middleware('auth')
->can('edit');
// Route::resource('jobs', JobController::class)->middleware('auth'); 


Route::view("/contact", 'contact', ['greeting' => 'Hello']);

//Auth
Route::controller(RegisteredUserController::class)->group(function(){
    Route::get('/register', [RegisteredUserController::class, 'create']);
    Route::post('/register', [RegisteredUserController::class, 'store']);
});
Route::controller(SessionController::class)->group(function() {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
    Route::post('/logout', [SessionController::class, 'destroy']);
});
 

<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('home');
// });
// | same as
// V
Route::view('/','home');
Route::view('/contact','contact');

// Route::controller(JobController::class)->group(function(){
//     Route::get('/jobs','index');
//     Route::get('/jobs/create','create');
//     Route::get('/jobs/{job}','show');
//     Route::post('/jobs','store');
//     Route::get('/jobs/{job}/edit','edit');
//     Route::patch('/jobs/{job}','update');
//     Route::delete('/jobs/{job}','destroy');
// });
// | same as
// V
Route::resource('jobs', JobController::class);

// Show default routes except
// Route::resource('jobs', JobController::class, [
//     'except' => ['edit']
// ]);

// Show default routes but only
// Route::resource('jobs', JobController::class, [
//     'only' => ['edit']
// ]);

Route::get('/register', [RegisteredUserController::class, 'create']);
Route::get('/register', [RegisteredUserController::class, 'store']);

Route::get('/login', [SessionController::class, 'create']);
Route::get('/login', [SessionController::class, 'store']);

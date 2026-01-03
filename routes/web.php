<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use App\Jobs\TranslateJob;
use App\Models\Job;
use Illuminate\Support\Facades\Route;

Route::get('test', function () {
    // \Illuminate\Support\Facades\Mail::to('errold.tumaque@gmail.com')->send(
    //     new \App\Mail\JobPosted()
    // );
    $job = Job::first();

    TranslateJob::dispatch($job);

    return 'Done';
});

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
//Route::resource('jobs', JobController::class);
//Route::resource('jobs', JobController::class)->only([['index','show']]);
//Route::resource('jobs', JobController::class)->except([['index','show']])->middleware('auth');
// Show default routes except
// Route::resource('jobs', JobController::class, [
//     'except' => ['edit']
// ]);

// Show default routes but only
// Route::resource('jobs', JobController::class, [
//     'only' => ['edit']
// ]);

Route::controller(JobController::class)->group(function(){
    Route::get('/jobs','index');
    Route::get('/jobs/create','create');
    Route::get('/jobs/{job}','show');
    Route::post('/jobs','store')
        ->middleware('auth');
    Route::get('/jobs/{job}/edit','edit')
        ->middleware('auth')
        ->can('edit', 'job');
    Route::patch('/jobs/{job}','update');
    Route::delete('/jobs/{job}','destroy');
});



Route::get('/register', [RegisteredUserController::class, 'create']);
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::get('/login', [SessionController::class, 'create']);
Route::post('/login', [SessionController::class, 'store']);
Route::post('/logout', [SessionController::class, 'destroy']);

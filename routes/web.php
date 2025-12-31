<?php

use Illuminate\Support\Facades\Route;
use App\Models\Job;

Route::get('/', function () {
    return view('home');
});

Route::get('/jobs', function () {   
    // regular paginateion
    $jobs = Job::with('employer')->latest()->paginate(10);
    // Previous and Next buttons replace numbers
    // $jobs = Job::with('employer')->simplePaginate(3);
    // $jobs = Job::with('employer')->cursorPaginate(3);

    return view('jobs.index', [
        'jobs' => $jobs
    ]);
});

Route::get('/jobs/create', function () {
    return view('jobs.create', [
    ]);
});


Route::get('/jobs/{id}', function ($id) {
   $job = Job::find($id);
    
    return view('jobs.show', [
        'job' => $job
    ]);
});

Route::post('/jobs', function() {
    // validation

    Job::create([
        'title' => request('title'),
        'salary' => request('salary'),
        'employer_id' => 1
    ]);

    return redirect('/jobs');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

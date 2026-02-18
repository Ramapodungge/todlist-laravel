<?php

use App\Http\Controllers\ControllerTask;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard/dashboard');
});

Route::get('/todolist', [ControllerTask::class, ('index')]);

Route::resource('tasks', ControllerTask::class);

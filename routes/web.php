<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TaskController;

Route::ApiResource('tasks', TaskController::class);

Route::get('/', function () {
    return view('welcome');
});

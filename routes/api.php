<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;


Route::get('/tasks', [TaskController::class, 'index']);
Route::post('/task/store', [TaskController::class, 'store']);
Route::get('/task/{id}', [TaskController::class, 'show']);
Route::delete('/task/delete/{id}', [TaskController::class, 'destroy']);
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/tasks', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store']);


Route::get('/tasks/complete/{id}', [TaskController::class, 'complete']);


Route::get('/tasks/due', [TaskController::class, 'indexByDueDate']);
Route::get('/tasks/delete/{id}', [TaskController::class, 'destroy']);
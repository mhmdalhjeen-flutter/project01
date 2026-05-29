<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;




Route::get('/tasks', [TaskController::class,'index']);
Route::post('/create', [TaskController::class,'create']);
Route::post('/delete/{id}', [TaskController::class, 'destory']);
Route::post('/edit/{id}', [TaskController::class , 'edit']);
Route::post('update', [TaskController::class , 'update']);
Route::get('/app', [TaskController::class,'app']);

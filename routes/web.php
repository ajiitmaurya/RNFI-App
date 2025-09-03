<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', 'App\Http\Controllers\User@login');
Route::post('/login', 'App\Http\Controllers\User@submitLogin');
Route::get('/register', 'App\Http\Controllers\User@register');
Route::post('/register', 'App\Http\Controllers\User@submitRegister');
Route::get('/logout', 'App\Http\Controllers\User@logout');

Route::get('/dashboard', 'App\Http\Controllers\TaskController@taskDashboard');
Route::get('/tasks', 'App\Http\Controllers\TaskController@create');
Route::post('/tasks', 'App\Http\Controllers\TaskController@submitNewTask');
Route::put('/tasks/{id}', 'App\Http\Controllers\TaskController@editTask');
Route::delete('/tasks/{id}', 'App\Http\Controllers\TaskController@deleteTask');

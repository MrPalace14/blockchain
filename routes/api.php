<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Faculty;
use App\Models\Department;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Get departments by faculty
Route::get('/faculties/{faculty}/departments', function (Faculty $faculty) {
    return $faculty->departments;
});

// Get options by department
Route::get('/departments/{department}/options', function (Department $department) {
    return $department->options;
});
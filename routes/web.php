<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Models\Faculty;
use App\Models\Department;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::get('admin/dashboard',[AdminController::class, 'admindashboard'])->middleware(['auth', 'admin'])->name('admin.dashboard');

//Controller for Faculty
Route::get('admin/faculties',[AdminController::class, 'faculty'])->name('managefaculties');
Route::post('add/faculty/add', [AdminController::class, 'addfaculty'])->name('addfaculty');



//departments routes
//test
Route::get('admin/viewdepartments7',[AdminController::class, 'viewfaculties'])->name('viewfaculties');
Route::post('add/department', [AdminController::class, 'adddepartment'])->name('adddepartment');        
//test faculty search
Route::get('admin/faculty/{faculty_id}/departments', [AdminController::class, 'viewDepartmentsByFaculty'])->name('faculty.departments');

//options route
Route::get('admin/{department}/options', [AdminController::class, 'options'])
    ->name('departments.options');
    // Save a new option for a department
Route::post('admin/{department}/options', [AdminController::class, 'storeOption'])
    ->name('options.store');

//Invitation route
Route::get('admin/invitations', [AdminController::class, 'invitations'])->name('invitations');
//to  sedn invitations
Route::post('admin/send-invite', [AdminController::class, 'sendInvite'])->name('sendInvite');

//registration with Token 
// Token-based registration (for invited students)
// Token-based registration routes (for invited students)
Route::get('/register/{token}', [App\Http\Controllers\Auth\RegisteredUserController::class, 'createWithToken'])
    ->name('register.token');

Route::post('/register/{token}', [App\Http\Controllers\Auth\RegisteredUserController::class, 'storeWithToken'])
    ->name('register.token.submit');

    //TO call departments and all
 // Get departments by faculty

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


require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\UserController;
use Illuminate\Database\Schema\IndexDefinition;     
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParkingController;
//for login
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'loginprocess'])->name('login.process');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout.process')->middleware('auth');


Route::middleware(['auth'])->group(function () {
    Route::any('/report_filter', [ParkingController::class, 'report_filter'])->name('report.filter');
    Route::get('/report', [ParkingController::class, 'report'])->name('report.index');
    Route::get('/statuss', [ParkingController::class, 'statuss'])->name('statuss');
});

// for admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin_dashboard', [UserController::class, 'admin_dashboard'])->name('admin.dashboard');
    Route::get('/add_employee', [UserController::class, 'add_employee'])->name('AddEmployee');
    Route::get('/user_list', [UserController::class, 'userlist'])->name('UserList');
    Route::post('/register_employee', [UserController::class, 'register_employee'])->name('reg_employee');
    Route::delete('/delete_employee/{id}', [UserController::class, 'delete_user'])->name('delete_user');
    Route::get('/edit_user/{id}', [UserController::class, 'edit_user'])->name('edit_user');
    Route::put('/update_user/{id}', [UserController::class, 'update_user'])->name('update_user');
});

// for employee 
Route::middleware(['auth', 'role:employee'])->group(function () {
    Route::get('/employee_dashboard', [UserController::class, 'employee_dashboard'])->name('employee.dashboard');
    Route::get('/select_slot', [ParkingController::class, 'select_slot'])->name('select_slot');
    Route::get('/add_parking', [ParkingController::class, 'addparking'])->name('add_parking');
    Route::post('/add_parking_record', [ParkingController::class, 'add_parking_record'])->name('add_parking_record');
    Route::get('/parking_list', [ParkingController::class, 'parking_list'])->name('parking_list');
    Route::post('/search_vehicle', [ParkingController::class, 'search_vehicle'])->name('search_vehicle');
    Route::get('/exit_parking', [ParkingController::class, 'exit_parking'])->name('exit_parking');
    Route::post('/exit_parking_record', [ParkingController::class, 'exit_parking_record'])->name('exit_parking_record');


});








    
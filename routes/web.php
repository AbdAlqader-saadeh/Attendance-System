<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ShiftController;

Route::get('/shifts/{id}/change' , [ShiftController::class , 'change'])->name('shifts.change');
Route::PUT('/change/{id}' , [ShiftController::class , 'changeshift'])->name('shifts.changeshift'); 
Route::PATCH('/users/{id}' , [UserController::class , 'activestatuse'])->name('users.activestatuse');


Route::resource('/' , AuthController::class);
Route::resource('/shifts' , ShiftController::class);
Route::resource('/users' , UserController::class);
Route::resource('/attendance' , AttendanceController::class);


Route::post('/login' , [AuthController::class , 'loginprocess'])->name('Auth.loginprocess');
Route::post('/register' , [AuthController::class , 'processForm'])->name('Auth.processForm');
Route::post('/change' , [AuthController::class , 'change'])->name('Auth.change');
Route::PUT('/update_password/{id}' , [AuthController::class , 'updatepassword'])->name('Auth.updatepassword');
Route::get('/changepassword/{id}' , [AuthController::class , 'changepassword'])->name('Auth.changepassword');
Route::get('/register' , [AuthController::class , 'register'])->name('Auth.register');
Route::get('/logout' , [AuthController::class , 'logout'])->name('Auth.logout');



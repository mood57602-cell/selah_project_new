<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\RequiredDocumentsController;
use App\Http\Controllers\UserDocumentsController;


Route::get('/', function () {
    return view('admin.auth.login');
});

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
require __DIR__.'/admin.php';
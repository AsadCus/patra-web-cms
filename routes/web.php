<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\ProcessOwnerController;
use App\Http\Controllers\AuthenticationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::prefix('admin')->name('admin.')->group(function(){
    Route::middleware(['web', 'disableBackButton'])->group(function(){
        Route::middleware(['loggedIn'])->group(function(){
            Route::get('/login', [AuthenticationController::class, 'login'])->name('login');
            Route::post('/post-login', [AuthenticationController::class, 'postLogin'])->name('post-login');
        });
        
        Route::get('/logout', [AuthenticationController::class, 'logout'])->name('logout');
    });

    Route::middleware(['auth:web', 'disableBackButton'])->group(function(){
        Route::get('/dashboard', function(){ return view('admin.pages.dashboard'); })->name('dashboard');
        Route::resource('/role-and-permission', RoleAndPermissionController::class);
        Route::resource('/vehicle', VehicleController::class);
        Route::resource('/driver', DriverController::class);
        Route::resource('/category', CategoryController::class);
        Route::resource('/ticket', TicketController::class);
        Route::resource('/admin', AdminController::class);
        Route::resource('/operator', OperatorController::class);
        Route::resource('/division', DivisionController::class);
        Route::resource('/process-owner', ProcessOwnerController::class);
        Route::resource('/technician', TechnicianController::class);
    });
});
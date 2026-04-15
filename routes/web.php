<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LendingController;
use App\Http\Controllers\ReturnedController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;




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

Route::get('/', function () {
    return view('landingpage');
})->name('landingpage');

Route::get('/login', [AuthController::class, 'showlogin'])->name('showlogin');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard/staff/lending/export', [LendingController::class,'export'])->name('lending.export');

Route::middleware(['role:admin'])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class,'admin'])->name('dashboard.admin');
    Route::get('/dashboard/category', [CategoryController::class,'index'])->name('category.index');
    Route::get('/dashboard/category/create', [CategoryController::class,'create'])->name('category.create');
    Route::post('/dashboard/category', [CategoryController::class,'store'])->name('category.store');
    Route::get('/dashboard/category/{id}/edit', [CategoryController::class,'edit'])->name('category.edit');
    Route::put('/dashboard/category/{id}', [CategoryController::class,'update'])->name('category.update');
    Route::delete('/dashboard/category/{id}', [CategoryController::class,'destroy'])->name('category.destroy');

    Route::get('/dashboard/item', [ItemController::class,'index'])->name('item.index');
    Route::get('/dashboard/item/create', [ItemController::class,'create'])->name('item.create');
    Route::post('/dashboard/item', [ItemController::class,'store'])->name('item.store');
    Route::get('/dashboard/item/{id}/edit', [ItemController::class,'edit'])->name('item.edit');
    Route::put('/dashboard/item/{id}', [ItemController::class,'update'])->name('item.update');
    Route::delete('/dashboard/item/{id}', [ItemController::class,'destroy'])->name('item.destroy');

    Route::get('/dashboard/user/admin', [UserController::class,'indexAdmin'])->name('user.admin.index');
    Route::get('/dashboard/user/staff', [UserController::class,'indexStaff'])->name('user.staff.index');
    Route::get('/dashboard/user/create', [UserController::class,'create'])->name('user.create');
    Route::post('/dashboard/user', [UserController::class,'store'])->name('user.store');
    Route::get('/dashboard/user/{id}/edit', [UserController::class,'edit'])->name('admin.edit');
    Route::put('/dashboard/user/{id}', [UserController::class,'update'])->name('admin.update');
    Route::delete('/dashboard/user/{id}', [UserController::class,'destroy'])->name('user.destroy');
    Route::post('/dashboard/user/{id}/reset', [UserController::class,'resetPassword'])->name('resetPassword');
    Route::get('/user/export', [UserController::class,'userExport'])->name('user.export');

    Route::get('/dashboard/item/{id}/checkLending', [ItemController::class,'checkLending'])->name('checkLending');
});

Route::middleware(['role:staff'])->group(function () {
    Route::get('/dashboard/staff', [DashboardController::class,'staff'])->name('dashboard.staff');
    Route::get('/dashboard/staff/item', [ItemController::class,'indexStaff'])->name('item.staff.index');
    Route::get('/dashboard/staff/lending', [LendingController::class,'index'])->name('lending.staff.index');
    Route::get('/dashboard/staff/lending/create', [LendingController::class,'create'])->name('lending.create');
    Route::post('/dashboard/staff/lending', [LendingController::class,'store'])->name('lending.store');
    Route::delete('/dashboard/staff/lending/{id}', [LendingController::class,'destroy'])->name('lending.destroy');
    Route::put('/dashboard/staff/{id}', [UserController::class,'updateStaff'])->name('staff.update');

    Route::post('/dashboard/staff/lending/{id}/return', [ReturnedController::class,'return'])->name('lending.return');
    Route::get('/dashboard/staff/returned', [ReturnedController::class,'index'])->name('returned.staff.index');

}); 
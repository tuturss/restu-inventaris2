<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LendingController;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;
use App\Exports\ItemsExport;
use App\Exports\LendingsExport;

    Route::get('/', function () {
        return view('layout');
    })->name('layout');

    Route::get('logout', [UserController::class, 'logout'])->name('logout');
    Route::post('/login', [UserController::class, 'login'])->name('login.user');
    Route::get('/dashboard', [Controller::class, 'landing'])->name('dashboard');
    
    Route::middleware(['auth', 'role:admin'])->group( function() {
        Route::prefix('/categories')->name('categories.')->group( function() {
            Route::get('/', [CategoryController::class, 'index'])->name('index');
            Route::post('/', [CategoryController::class, 'store'])->name('store');
            Route::patch('/update/{id}', [CategoryController::class, 'update'])->name('update');
        });

        Route::get('/items/export', function () {
            return Excel::download(new ItemsExport, 'items.xlsx');
        })->name('items.export');

        Route::prefix('/items')->name('items.')->group( function() {
            Route::get('/', [ItemController::class, 'index'])->name('index');
            Route::post('/', [ItemController::class, 'store'])->name('store');
            Route::patch('/update/{id}', [ItemController::class, 'update'])->name('update');
        });

        Route::get('/users/export', function () {
            return Excel::download(new UsersExport, 'users.xlsx');
        })->name('users.export');

        Route::prefix('/users')->name('users.')->group( function() {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::patch('/update/{id}', [UserController::class, 'update'])->name('admin.update');
            Route::delete('/delete/{id}', [UserController::class, 'delete'])->name('delete');
            Route::post('/reset/{id}', [UserController::class, 'reset'])->name('reset');
            Route::get('/admin/staff', [UserController::class, 'staffIndex'])->name('admin.staff.index');
        });
    });

    Route::middleware(['auth', 'role:staff'])->group( function() {
        Route::get('/lendings/export', function() {
            return Excel::download(new LendingsExport, 'lendings.xlsx');
        })->name('lendings.export');

        Route::prefix('/lendings')->name('lendings.')->group( function() {
            Route::get('/', [LendingController::class, 'index'])->name('index');
            Route::post('/', [LendingController::class, 'store'])->name('store');
            Route::patch('/return/{id}', [LendingController::class, 'return'])->name('return');
            Route::delete('/delete/{id}', [LendingController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('/items/staff')->name('items.staff.')->group( function() {
            Route::get('/', [ItemController::class, 'staffIndex'])->name('index');
        });

        Route::prefix('/users/staff')->name('users.staff.')->group( function() {
            Route::get('/', [UserController::class, 'staffIndex'])->name('index');
            Route::patch('/update/staff/{id}', [UserController::class, 'update'])->name('update');
        });
    });

    
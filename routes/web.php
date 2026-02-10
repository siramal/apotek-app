<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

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
    Route::middleware(['isNotLogin'])->group(function() {
        Route::get('/', [UserController::class, 'showLogin'])->name('login');
        Route::post('/', [UserController::class, 'login'])->name('login.user');
    });

 

    Route::middleware(['isLogin'])->group(function() {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    Route::get('/home', [Controller::class, 'landing'])->name('home'); 
    
    Route::middleware(['isAdmin'])->group(function() {
        Route::prefix('/medicines')->name('medicines.')->group(function(){
            
            Route::get('/add', [MedicineController::class, 'create'])->name('create');
            Route::post('/add', [MedicineController::class, 'store'])->name('store');
            Route::get('/', [MedicineController::class, 'index'])->name('index');
            // {id} : path dinamis berisi data id, untuk mencari spsifikasi data berdasarkan field tertentu
            Route::delete('/delete/{id}', [MedicineController::class, 'destroy'])->name('delete');
            Route::get('/edit/{id}', [MedicineController::class, 'edit'])->name('edit');
            Route::patch('/edit/{id}', [MedicineController::class, 'update'])->name('update'); 
            Route::put('/edit/stock/{id}', [MedicineController::class, 'updateStock'])->name('updateStock'); 
        });
        
        
        Route::prefix('manage-account')->name('manage-account.')->group(function() {
            Route::get('/add', [UserController::class, 'create'])->name('create');
            Route::post('/add', [UserController::class, 'store'])->name('store');
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
            Route::patch('/edit/{id}', [UserController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        });

        //pembelian
        Route::get('/orders/data', [OrderController::class, 'indexAdmin'])->name('orders.data');
        Route::get('/orders/export-excel', [OrderController::class, 'exportExcel'])->name('orders.export-excel');
        
    });

    Route::middleware(['isKasir'])->group(function() {
        Route::prefix('/order')->group(function() {
            //pembelian
            Route::get('/', [OrderController::class, 'index'])->name('orders.index');
            Route::get('/orders/create',[OrderController::class, 'create'])->name('orders.create');
            Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
            Route::get('/orders/print {id}', [OrderController::class, 'show'])->name('orders.print');
            Route::get('/print/pdf/{id}', [OrderController::class, 'printPDF'])->name('orders.print.pdf');


    
        });
    });
});
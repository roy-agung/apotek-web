<?php

use Illuminate\Support\Facades\Route;
// pemanggilan file controller
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\UserController;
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

// Route::httpmethod('/url', [namaController::class, namaFunction])->name('nama_route');
// httpmethod :
// get -> mengambil data
// post -> menambah data
// patch/put -> mengubah data
// delete -> menghapus data
// /url dan name() harus beda/unique
Route::middleware(['isGuest'])->group(function () {
    Route::get('/', [UserController::class, 'login'])->name('login');
    Route::post('/login/auth', [UserController::class, 'loginAuth'])->name('login.auth');
});

Route::middleware(['isLogin'])->group(function () {

    // url : kebab case, name : snack case, controller&function : camel case
    Route::get('/landing-page', [LandingPageController::class, 'index'])->name('landing_page');
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');
    
    Route::middleware(['isAdmin'])->group(function () {
        // mengelola data medicines
        Route::get('/medicines', [MedicineController::class, 'index'])->name('medicines');
        Route::get('/medicines/add', [MedicineController::class, 'create'])->name('medicines.add');
        Route::post('/medicines/add', [MedicineController::class, 'store'])->name('medicines.add.store');
        // /{namaPathDinamis} : path dinamis, nilainya akan berubah-ubah (harus diisi ketika mengakses route) -> ketika akses di blade nya menjadi href="{{ route('name_route', $isiPathDinamis) }}" atau action="{{ route('name_route', $isiPathDinamis) }}"
        // fungsi path dinamis : spesifikasi data yg akan diproses
        Route::delete('/medicines/delete/{id}', [MedicineController::class, 'destroy'])->name('medicines.delete');
        // edit pake {id} karna perlu spesifikasi data mana yg mau diedit
        Route::get('/medicines/edit/{id}', [MedicineController::class, 'edit'])->name('medicines.edit');
        Route::patch('/medicines/edit/{id}', [MedicineController::class, 'update'])->name('medicines.edit.update');
        // Route::get('medicines/stock', [MedicineController::class, 'updateEdit'])->name('medicine.stok.edit');
        Route::put('/medicines/update-stok/{id}', [MedicineController::class, 'stokEdit'])->name('medicine.stok.edit');

        //bagian user

        Route::get('/user', [UserController::class, 'index'])->name('user');

        Route::get('/login/add', [UserController::class, 'create'])->name('login.add');
        Route::post('/login/add/proses', [UserController::class, 'store'])->name('login.add.proses');

        Route::delete('/user/delete/{id}', [UserController::class, 'destroy'])->name('users.delete');

        Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
        Route::patch('/user/update/{id}', [UserController::class, 'update'])->name('user.edit.update');
        Route::get('/orders/admin', [OrderController::class, 'IndexAdmin'])->name('orders.admin');
        Route::get('/orders/export/excel', [OrderController::class, 'exportExcel'])->name('orders.export.excel');
    });

    Route::middleware(['IsKasir'])->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders');
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/struk/{id}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('/download/{id}', [OrderController::class, 'downloadPDF'])->name('orders.download');
    });
});




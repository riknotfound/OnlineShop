<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DetailsController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UserController;

Route::get('/', [BerandaController::class, 'index']);

Route::get('/home', [BerandaController::class, 'index']);
Route::get('/produk', [ProdukController::class, 'index']);
Route::get('/about', [AboutController::class, 'index']);
Route::get('/produk/detail/{id}', [ProdukController::class, 'detail'])->name('detail');
Route::get('/product/delete/{id}', [ProdukController::class, 'delete'])->name('product-delete');
Route::get('/product/edit/{id}', [ProdukController::class, 'edit'])->name('product-edit');
Route::post('/product/edit/{id}', [ProdukController::class, 'update'])->name('product-edit');

Route::middleware(['member'])->group(function() {
    Route::get('/cart', [CartController::class, 'show']);
    Route::get('/cart/{id}', [CartController::class, 'store'])->name('keranjang');
    Route::post('/cart/tambah/{id}', [CartController::class, 'tambah' ])->name('cart-tambah');
    Route::post('/cart/kurang/{id}', [CartController::class, 'kurang'])->name('cart-kurang');
});

Route::middleware(['administrator'])->group(function(){

    Route::get('/administrator', [AdminController::class, 'index']);
    Route::get('/administrator/product', [AdminController::class, 'product']);
    Route::get('/administrator/product/create', [ProdukController::class, 'create'])->name('product-create');
    Route::post('/administrator/product/create', [ProdukController::class, 'store'])->name('product-store');

    Route::get('/administrator/category', [AdminController::class, 'category'])->name('admin.category');
    Route::post('/administrator/category', [CategoryController::class, 'store'])->name('admin.category.store');
    Route::get('/administrator/category/edit/{id}', [AdminController::class, 'category'])->name('admin.category.edit');
    Route::get('/administrator/category/delete/{id}', [CategoryController::class, 'delete'])->name('admin.category.delete');
    Route::post('/administrator/category/edit/{id}', [CategoryController::class, 'update'])->name('admin.category.update');

    Route::get('/administrator/member',[AdminController::class, 'member'])->name('admin.member');
    Route::get('/administrator/member/create', [MemberController::class, 'create'])->name('admin.member.create');
    Route::post('/administrator/member/create', [MemberController::class, 'store'])->name('admin.member.store');
    Route::get('/administrator/member/edit/{id}', [MemberController::class, 'edit'])->name('admin.member.edit');


});

Route::get('/administrator/login', [UserController::class,'login'])->name('admin.login');
Route::get('/administrator/logout', [UserController::class,'logout']);
Route::post('/administrator/auth', [UserController::class, 'auth']);
Route::get('/member/login', [UserController::class, 'member']);
Route::post('/member/auth', [UserController::class, 'authmember']);
Route::get('/profil', [ProfilController::class, 'profil']);
Route::post('/profil', [ProfilController::class, 'update'])->name('update-profil');

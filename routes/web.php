<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

Route::middleware(['preventBackHistory'])->group(function () {
      //login
      Route::get('/', [UserController::class, 'showlogin'])->name('loginform');
      Route::post('/login', [UserController::class, 'login'])->name('login');

      //login
      Route::get('/register', [UserController::class, 'registerform'])->name('register.form');
      Route::post('/register', [UserController::class, 'register'])->name('register');

      //admin_index
      Route::get('/admin_index', [ProductController::class, 'adminindex'])->name('adminindex');
      Route::get('/spadmin_index', [ProductController::class, 'superadmin'])->name('superadmin');
      Route::get('/user_index', [ProductController::class, 'userindex'])->name('userindex');

      //add form
      Route::get('/addform', [ProductController::class, 'showadd'])->name('showadd');
      Route::post('/add', [ProductController::class, 'add'])->name('add');
      Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('edit');
      Route::put('/update/{id}', [ProductController::class, 'update'])->name('update');
      Route::delete('/delete/{id}', [ProductController::class, 'delete'])->name('delete');

      //add cart
      Route::post('/addcart/{id}', [ProductController::class, 'addcart'])->name('addcart');
      Route::get('/addtocart', [ProductController::class, 'addtocart'])->name('addtocart');
      Route::get('/profile', [ProductController::class, 'profile'])->name('profile');
      Route::delete('/deletecart/{id}', [ProductController::class, 'deletecart'])->name('deletecart');

      //order placing

      Route::post('/place-order/{id}', [OrderController::class, 'placeOrder'])
            ->name('place.order');
      Route::put('/confirm/{id}', [OrderController::class, 'confirm'])->name('confirm');

      //logout

      Route::get('/logout', [UserController::class, 'logout'])->name('logout');
});
<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\paymentController;
use App\Http\Controllers\Admin\profileController;
use App\Http\Controllers\Admin\saleInfo;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'admins','middleware'=>'admin'],function(){
    Route::get('page',[AdminController::class,'adminHome'])->name('adminHome');
});

// admin category
Route::group(['prifix' => 'category'],function(){
    Route::get('categoryList',[CategoryController::class,'list'])->name('category#list');
    Route::post('create',[CategoryController::class,'createCategory'])->name('category#create');
    Route::get('delete/{id}',[CategoryController::class,'deleteCategory'])->name('category#delete');

    Route::get('updatePage/{id}',[CategoryController::class,'UpdatePage'])->name('category#UpdatePage');
    Route::post('update/{id}',[CategoryController::class,'update'])->name('category#update');
});

//profile
Route::group(['prifix' => 'profile'],function(){
    Route::get('password',[profileController::class,'changePasswordPage'])->name('changePasswordPage');
    Route::post('password',[profileController::class,'changePassword'])->name('changePassword');

    Route::get('accprofile',[profileController::class,'profilePage'])->name('profile#Page');

    Route::get('editProfile',[profileController::class,'editProfilePage'])->name('editProfilepPage');
    Route::post('updateProfile',[profileController::class,'editProfile'])->name('editProfile');

    Route::group(['middleware'=>'superadmin'],function(){
        Route::get('add/newAdmin',[profileController::class,'addNewAdminPage'])->name('addNewAdminPage');
        Route::post('newAdmin',[profileController::class,'addNewAdmin'])->name('addNewAdmin');

        Route::get('adminList',[profileController::class,'adminListPage'])->name('admin#list#page');
        Route::get('removeAdmin/{id}',[profileController::class,'deleteAdmin'])->name('deleteAdmin');

        Route::get('userList',[profileController::class,'userListPage'])->name('user#List#Page');
        Route::get('removeUser/{id}',[profileController::class,'deleteUser'])->name('deleteUser');

    });

});

//paymet method
Route::group(['prifix' => 'payment'],function(){
    Route::get('paymentPage',[paymentController::class,'paymentPage'])->name('paymentPage');
    Route::post('paymentProcess',[paymentController::class,'paymentProcess'])->name('paymentProcess');
});

Route::group(['prefix'=>'product'],function(){
    Route::get('add/addProduct',[ProductController::class,'addProductPage'])->name('add#Product#Page');
    Route::post('addProduct',[ProductController::class,'addProduct'])->name('add#Product');

    Route::get('productList/{amt?}',[ProductController::class,'productListPage'])->name('product#List#Page');
    Route::get('remove/product/{id}',[ProductController::class,'deleteProduct'])->name('delete#Product');
    Route::get('product/detail/{id}',[ProductController::class,'productDetail'])->name('product#detail#page');
    Route::get('product/update/{id}',[ProductController::class,'productUpdatePage'])->name('product#Update#Page');
    Route::post('update',[ProductController::class,'productUpdate'])->name('product#Update');
});

Route::group(['prefix'=>'order'],function(){
    Route::get('list',[OrderController::class,'orderListPage'])->name('order#List#Page');
    Route::get('detail/{orderCode}',[OrderController::class,'orderDetail'])->name('order#Detail#Page');

    Route::get('changeStatus',[OrderController::class,'changeStatus'])->name('change#status');
    Route::get('orderConfirm',[OrderController::class,'orderConfirm'])->name('order#Confirm');
    Route::get('orderReject',[OrderController::class,'orderReject'])->name('order#Reject');

    Route::get('saleInfo',[saleInfo::class,'saleInfo'])->name('sale#Info');
    Route::get('saleDetail/{orderCode}',[saleInfo::class,'saleDetail'])->name('sale#Detail');
});

Route::get('contactPage',[ContactController::class,'contactPage'])->name('contact#Page');

<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'user','middleware'=>'auth'],function(){

    Route::get('/home/{id?}',[UserController::class,'userhome'])->name('userHome');
    Route::get('profile',[UserController::class,'userProfilePage'])->name('userProfile#Page');
    Route::get('profileEdit',[UserController::class,'profileEditPage'])->name('profileEdit#Page');
    Route::post('editProcess',[UserController::class,'profileEditProcess'])->name('profile#EditProcess');
    Route::get('password',[UserController::class,'passwordPage'])->name('password#Page');
    Route::post('passwordProcess',[UserController::class,'passwordProcess'])->name('password#Process');
});

Route::group(['prefix' => 'product'],function(){
    Route::get('detail/{id}/{ctId}',[ProductController::class,'detailPage'])->name('detail#Page');

    Route::post('addToCart',[ProductController::class,'addToCartProcess'])->name('add#ToCart');
    Route::get('cart',[ProductController::class,'cartPage'])->name('cart#Page');

    Route::get('cart/delete',[ProductController::class,'cartDelete'])->name('cart#Delete');
    Route::get('productApi',[ProductController::class,'productsApi'])->name('product#Api');

    Route::post('temp/cart',[ProductController::class,'tempCart'])->name('temp#Cart');
    Route::get('paymentPage',[ProductController::class,'paymentProcessPage'])->name('product#ProcessPage');
    Route::post('payment',[ProductController::class,'paymentProcess'])->name('product#Process');
    Route::get('orderPage',[ProductController::class,'orderPage'])->name('order#Page');

});

Route::group(['prefix'=> 'contact'],function(){
    Route::get('toAdmin',[ContactController::class,'toAdmin'])->name('contact#ToAdmin');
    Route::post('contactProcess',[ContactController::class,'contactProcess'])->name('contact#Process');

    //comment section
    Route::post('comment',[CommentController::class,'commentProcess'])->name('commentProcess');

    //rating section
    Route::post('rating',[RatingController::class,'ratingProcess'])->name('ratingProcess');
});

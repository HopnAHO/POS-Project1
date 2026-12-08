<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialoginController;

require_once __DIR__.'/admin.php';
require_once __DIR__.'/user.php';

// Route::get('/', function () {
//     return view('welcome');
// });
Route::redirect('/', 'login');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

//google login and github login

Route::get('/auth/{provider}/redirect',[SocialoginController::class,'redirect']);

Route::get('/auth/{provider}/callback',[SocialoginController::class,'callback']);

<?php
use App\Http\Controllers\auth\FacebookController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;
// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::controller(FacebookController::class)->group(function(){
    Route::get('auth/facebook', 'redirectToFacebook')->name('auth.facebook');
    Route::get('auth/facebook/callback', 'handleFacebookCallback');
});

Route::prefix('admin')->middleware('auth')->group(function(){
    Route::get('/dasboard',[DashboardController::class,'index'])->name('dashboard');
    Route::get('/profile',[DashboardController::class, 'profile'])->name('users.profile');
    Route::post('/profile/update',[DashboardController::class, 'update'])->name('users.profile.update');
    Route::prefix('users')->group(function(){
        Route::get('/people-you-may-know',[UserController::class,'index'])->name('may.know.list');
        Route::get('/my-friends',[UserController::class,'myFriends'])->name('my.friends');

        Route::get('/add-friend/{receiver}',[UserController::class, 'addFriend'])->name('add.friend');
         Route::get('/requests',[UserController::class,'allRequest'])->name('request');
        Route::get('/accept-request/{id}',[UserController::class, 'acceptReuqest'])->name('accpet.request');
        Route::get('/show-profile/{id}',[UserController::class, 'showProfile'])->name('show.profile');
    });

});
require __DIR__.'/auth.php';

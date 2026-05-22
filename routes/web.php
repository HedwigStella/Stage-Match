<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

use Illuminate\Support\Facades\Auth;

Route::get('/dashboard', function () {

    $user = Auth::user();

    if ($user->role->name === 'bedrijf') {
        return view('dashboard-bedrijf');
    }

    return view('dashboard-student');

})->middleware(['auth'])->name('dashboard');

Route::get("/users/all", [UserController::class, "index"]);

require __DIR__.'/settings.php';

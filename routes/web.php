<?php

use App\Http\Controllers\HomePageController;
use App\Http\Controllers\NavBarController;
use Illuminate\Support\Facades\Route;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomePageController::class, 'index'])->name('homepage');

Route::get('/academics', [NavBarController::class, 'academicsbasic'])->name('academicsbasic');

Route::get('/admission/enrollment-procedure', [NavBarController::class, 'admissionenrollment'])->name('admissionenrollment');

Route::get('/admission/requirements', [NavBarController::class, 'admissionrequirements'])->name('admissionrequirements');

Route::get('/about/history', [NavBarController::class, 'abouthistory'])->name('abouthistory');

Route::get('/about/mvp', [NavBarController::class, 'aboutmvp'])->name('aboutmvp');

Route::get('/about/spcchymn', [NavBarController::class, 'aboutspcchymn'])->name('aboutspcchymn');


Route::get('/navbar-dropdown/admissions/requirements', function () {
    // Dots represent the folders inside resources/views
    return view('navbar-dropdown.admissions.requirements');
});



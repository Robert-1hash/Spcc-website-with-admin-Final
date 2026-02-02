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
Route::get('/try', [HomePageController::class, 'try'])->name('try');

Route::get('/academic-pre-school', [NavBarController::class, 'academicpreschool'])->name('preschool');
Route::get('/academic-elementary', [NavBarController::class, 'academicelementary'])->name('elementary');
Route::get('/academic-highschool', [NavBarController::class, 'academichighschool'])->name('highschool');
Route::get('/academic-ICT', [NavBarController::class, 'academicICT'])->name('ICT');
Route::get('/academic-ABM', [NavBarController::class, 'academicABM'])->name('ABM');
Route::get('/academic-HUMSS', [NavBarController::class, 'academicHUMSS'])->name('HUMSS');
Route::get('/academic-GAS', [NavBarController::class, 'academicGAS'])->name('GAS');
Route::get('/academic-HE', [NavBarController::class, 'academicHE'])->name('HE');
Route::get('/academic-STEM', [NavBarController::class, 'academicSTEM'])->name('STEM');
Route::get('/academic-BSIT', [NavBarController::class, 'academicBSIT'])->name('BSIT');
Route::get('/academic-BSBA', [NavBarController::class, 'academicBSBA'])->name('BSBA');
Route::get('/academic-BSHM', [NavBarController::class, 'academicBSHM'])->name('BSHM');
Route::get('/academic-BSTM', [NavBarController::class, 'academicBSTM'])->name('BSTM');

//ADMISSION
Route::get('/admission/enrollment-procedure', [NavBarController::class, 'admissionenrollment'])->name('admissionenrollment');

Route::get('/admission/requirements', [NavBarController::class, 'admissionrequirements'])->name('admissionrequirements');


//ABOUT

Route::get('/about/history', [NavBarController::class, 'abouthistory'])->name('abouthistory');

Route::get('/about/mvp', [NavBarController::class, 'aboutmvp'])->name('aboutmvp');

Route::get('/about/spcchymn', [NavBarController::class, 'aboutspcchymn'])->name('aboutspcchymn');

// Route::get('/about/administrator', [NavBarController::class, 'aboutadministrator'])->name('aboutadministrator');


// contact
Route::get('/contact/contactspcc', [NavBarController::class, 'contactSPCC'])->name('contactSPCC');

Route::get('/contact/inquiries', [NavBarController::class, 'contactINQUIRIES'])->name('contactINQUIRIES');

//campuslife
Route::get('/campuslife/campuscalendar', [NavBarController::class, 'campusCalendar'])->name('campusCalendar');

Route::get('/campuslife/studentorg', [NavBarController::class, 'campusOrg'])->name('campusOrg');

//orginfo
Route::get('/campuslife/studentorginfo/orginfo', [NavBarController::class, 'infoitsa'])->name('infoitsa');




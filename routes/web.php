<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/',[FrontendController::class,'index'])->name('landing');

//About
Route::get('/about',[FrontendController::class,'about'])->name('about');

//Contact
Route::get('/contact',[FrontendController::class,'contact'])->name('contact');
Route::post('/contact',[FrontendController::class,'contactStore'])->name('contact.store');

//Sponsor
Route::get('/sponsor',[FrontendController::class,'sponsor'])->name('sponsor');

//Sponsors
Route::get('/sponsors',[FrontendController::class,'sponsors'])->name('sponsors');
